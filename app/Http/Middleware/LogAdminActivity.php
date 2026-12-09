<?php

namespace App\Http\Middleware;

use App\Services\ActivityLogWriter;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class LogAdminActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        $started = microtime(true);
        try {
            $response = $next($request);
        } catch (Throwable $e) {
            $this->record($request, 500, $started);
            throw $e;
        }
        $this->record($request, $response->getStatusCode(), $started);
        return $response;
    }

    private function record(Request $request, int $status, float $started): void
    {
        if ($request->is('api/activity-logs/track') || $request->is('api/activity-logs/*')) return;
        $user = $request->user();
        if (! $user) return;
        // Ignore polling and read-only API calls that do not represent a page or user action.
        $isPage = $request->isMethod('GET') && ! $request->is('api/*');
        $isApi = $request->is('api/*');
        $isMutation = in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true);
        if (! $isPage && ! $isApi && ! $isMutation) return;
        try {
            app(ActivityLogWriter::class)->write($request, ($isPage ? 'page.view.' : 'api.') . strtolower($request->method()) . '.' . str_replace('/', '.', $request->path()), 'backend', [
                'status_code' => $status,
                'duration_ms' => (int) round((microtime(true) - $started) * 1000),
                'metadata' => ['successful' => $status < 400],
            ]);
        } catch (Throwable $e) {
            report($e);
        }
    }
}
