<?php

namespace App\Services;

use App\Models\SystemBackup;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;
use ZipArchive;

class SystemBackupService
{
    public function create(?int $userId = null, string $type = 'manual'): SystemBackup
    {
        $startedAt = microtime(true);
        $record = SystemBackup::create([
            'filename' => 'pending',
            'status' => 'running',
            'type' => $type,
            'created_by' => $userId,
        ]);

        $work = storage_path('app/backup-work/' . uniqid('backup_', true));
        $encryptedPath = null;

        try {
            File::ensureDirectoryExists($work, 0700, true);

            $dumpJson = $work . '/database.json';
            $this->dumpDatabase($dumpJson);

            $zipPath = $work . '/package.zip';
            $this->buildArchive($zipPath, $dumpJson);

            $encrypted = Crypt::encryptString(file_get_contents($zipPath));
            $filename = 'shypatap-backup-' . now()->format('Ymd-His') . '-' . strtolower(bin2hex(random_bytes(3))) . '.zip.enc';
            $directory = storage_path('app/private/system-backups');

            File::ensureDirectoryExists($directory, 0700, true);
            $encryptedPath = $directory . '/' . $filename;
            File::put($encryptedPath, $encrypted);
            @chmod($encryptedPath, 0600);

            $record->update([
                'filename' => $filename,
                'size_bytes' => filesize($encryptedPath),
                'status' => 'completed',
                'completed_at' => now(),
                'duration_ms' => (int) round((microtime(true) - $startedAt) * 1000),
            ]);

            $this->applyRetention();

            return $record->fresh();
        } catch (Throwable $e) {
            if ($encryptedPath && is_file($encryptedPath)) {
                @unlink($encryptedPath);
            }

            $record->update([
                'status' => 'failed',
                'duration_ms' => (int) round((microtime(true) - $startedAt) * 1000),
                'error_message' => mb_substr($e->getMessage(), 0, 4000),
            ]);

            Log::error('System backup failed', ['backup_id' => $record->id, 'exception' => $e]);
            throw $e;
        } finally {
            File::deleteDirectory($work);
        }
    }

    private function dumpDatabase(string $target): void
    {
        $tables = $this->getPublicTables()
            ->reject(fn(string $table) => in_array($table, ['system_backups', 'system_backup_settings', 'migrations'], true))
            ->values();

        $tablesData = [];
        foreach ($tables as $table) {
            $tablesData[$table] = DB::table($table)
                ->get()
                ->map(fn($row) => (array) $row)
                ->all();
        }

        $payload = [
            'application' => 'ShypaTap',
            'format' => 2,
            'driver' => config('database.default'),
            'exported_at' => now()->toIso8601String(),
            'tables' => $tablesData,
        ];

        $json = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        if (file_put_contents($target, $json) === false) {
            throw new RuntimeException('Database JSON faýlyny ýazyp bolmady.');
        }
    }

    private function buildArchive(string $target, string $dumpJson): void
    {
        if (!class_exists(ZipArchive::class)) {
            throw new RuntimeException('PHP ZipArchive giňeltmesi gurnalmady.');
        }

        $zip = new ZipArchive();
        if ($zip->open($target, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Backup ZIP arhiwini döretmek başartmady.');
        }

        $zip->addFile($dumpJson, 'database/database.json');
        $zip->addFromString('backup-manifest.json', json_encode([
            'application' => 'ShypaTap',
            'format' => 2,
            'created_at' => now()->toIso8601String(),
            'database_driver' => config('database.default'),
            'includes' => ['database/database.json', 'storage/app/public', 'storage/app/private (excluding backups)'],
            'excludes' => ['.env', 'vendor', 'node_modules', 'logs', 'cache', 'system-backups'],
        ], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));

        foreach ([storage_path('app/public') => 'storage/app/public', storage_path('app/private') => 'storage/app/private'] as $source => $prefix) {
            if (!is_dir($source)) {
                continue;
            }

            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($source, \FilesystemIterator::SKIP_DOTS)
            );

            foreach ($iterator as $file) {
                if (!$file->isFile()) {
                    continue;
                }

                $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($source) + 1));
                if (str_starts_with($relative, 'system-backups/') || str_starts_with($relative, 'backup-work/')) {
                    continue;
                }
                if (preg_match('~(^|/)(\.env|\.git|vendor|node_modules|logs|framework/cache)(/|$)~i', $relative)) {
                    continue;
                }

                $zip->addFile($file->getPathname(), $prefix . '/' . $relative);
            }
        }

        $zip->close();
    }

    public function restore(SystemBackup $backup): void
    {
        $path = storage_path('app/private/system-backups/' . $backup->filename);
        if (!is_file($path)) {
            throw new RuntimeException('Backup faýly tapylmady.');
        }

        $stage = storage_path('app/backup-restore/' . uniqid('restore_', true));
        File::ensureDirectoryExists($stage, 0700, true);

        try {
            $plain = Crypt::decryptString(file_get_contents($path));
            $zipPath = $stage . '/payload.zip';
            file_put_contents($zipPath, $plain);

            $zip = new ZipArchive();
            if ($zip->open($zipPath) !== true) {
                throw new RuntimeException('Backup arhiwi nädogry.');
            }

            for ($i = 0; $i < $zip->numFiles; $i++) {
                $name = str_replace('\\', '/', $zip->getNameIndex($i));
                if (str_starts_with($name, '/') || preg_match('~(^|/)\.\.(/|$)~', $name)) {
                    throw new RuntimeException('Backup içinde howply faýl ýoly tapyldy.');
                }
            }

            if ($zip->locateName('backup-manifest.json') === false || $zip->locateName('database/database.json') === false) {
                throw new RuntimeException('Backup mazmuny doly däl.');
            }

            $zip->extractTo($stage);
            $zip->close();

            $preRestore = $this->create(auth()->id(), 'pre-restore');

            $rawJson = file_get_contents($stage . '/database/database.json');
            $decoded = json_decode((string) $rawJson, true, 512, JSON_THROW_ON_ERROR);
            $tablesData = $decoded['tables'] ?? [];
            if (!is_array($tablesData)) {
                throw new RuntimeException('Backup database maglumaty nädogry.');
            }

            $this->restoreTables($tablesData);

            SystemBackup::create([
                'filename' => $preRestore->filename,
                'size_bytes' => $preRestore->size_bytes,
                'duration_ms' => $preRestore->duration_ms,
                'status' => 'completed',
                'type' => 'pre-restore',
                'created_by' => auth()->id(),
                'completed_at' => now(),
            ]);

            foreach (['public' => storage_path('app/public'), 'private' => storage_path('app/private')] as $name => $destination) {
                $source = $stage . '/storage/app/' . $name;
                if (!is_dir($source)) {
                    continue;
                }

                $iterator = new \RecursiveIteratorIterator(
                    new \RecursiveDirectoryIterator($source, \FilesystemIterator::SKIP_DOTS),
                    \RecursiveIteratorIterator::SELF_FIRST
                );

                foreach ($iterator as $item) {
                    $relative = substr($item->getPathname(), strlen($source) + 1);
                    if ($name === 'private' && (str_starts_with($relative, 'system-backups/') || str_starts_with($relative, 'backup-work/'))) {
                        continue;
                    }

                    $target = $destination . '/' . $relative;
                    if ($item->isDir()) {
                        File::ensureDirectoryExists($target);
                    } else {
                        File::ensureDirectoryExists(dirname($target));
                        copy($item->getPathname(), $target);
                    }
                }
            }
        } finally {
            File::deleteDirectory($stage);
        }
    }

    private function restoreTables(array $tablesData): void
    {
        $driver = DB::getDriverName();

        DB::beginTransaction();
        try {
            if ($driver === 'pgsql') {
                DB::statement("SET session_replication_role = 'replica'");
            } elseif ($driver === 'mysql' || $driver === 'mariadb') {
                DB::statement('SET FOREIGN_KEY_CHECKS=0');
            }

            foreach ($tablesData as $table => $rows) {
                if (!is_string($table) || !is_array($rows)) {
                    continue;
                }

                if ($driver === 'pgsql') {
                    DB::statement('TRUNCATE TABLE "' . str_replace('"', '""', $table) . '" RESTART IDENTITY CASCADE');
                } else {
                    DB::table($table)->delete();
                }

                foreach (array_chunk($rows, 200) as $chunk) {
                    if (!empty($chunk)) {
                        DB::table($table)->insert($chunk);
                    }
                }
            }

            if ($driver === 'pgsql') {
                DB::statement("SET session_replication_role = 'origin'");
            } elseif ($driver === 'mysql' || $driver === 'mariadb') {
                DB::statement('SET FOREIGN_KEY_CHECKS=1');
            }

            DB::commit();
        } catch (Throwable $e) {
            DB::rollBack();
            if ($driver === 'pgsql') {
                @DB::statement("SET session_replication_role = 'origin'");
            } elseif ($driver === 'mysql' || $driver === 'mariadb') {
                @DB::statement('SET FOREIGN_KEY_CHECKS=1');
            }
            throw $e;
        }
    }

    private function getPublicTables()
    {
        $driver = DB::getDriverName();

        if ($driver === 'pgsql') {
            return collect(DB::select("SELECT tablename FROM pg_tables WHERE schemaname = 'public'"))
                ->pluck('tablename');
        }

        if ($driver === 'mysql' || $driver === 'mariadb') {
            return collect(DB::select('SHOW TABLES'))
                ->map(fn($row) => (string) reset((array) $row));
        }

        return collect(DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'"))
            ->pluck('name');
    }

    public function applyRetention(): void
    {
        $keep = (int) (DB::table('system_backup_settings')->value('retention_count') ?? 10);

        SystemBackup::where('status', 'completed')
            ->orderByDesc('completed_at')
            ->skip(max(1, $keep))
            ->take(1000)
            ->get()
            ->each(function ($item) {
                $file = storage_path('app/private/system-backups/' . $item->filename);
                if (is_file($file)) {
                    @unlink($file);
                }
                $item->delete();
            });
    }

    public function filePath(SystemBackup $backup): string
    {
        $path = storage_path('app/private/system-backups/' . $backup->filename);
        if (!is_file($path)) {
            throw new RuntimeException('Backup faýly tapylmady.');
        }

        return $path;
    }
}
