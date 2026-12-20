<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemBackup extends Model
{
    protected $fillable = ['filename', 'size_bytes', 'duration_ms', 'status', 'type', 'created_by', 'completed_at', 'error_message'];
    protected function casts(): array { return ['completed_at' => 'datetime', 'size_bytes' => 'integer', 'duration_ms' => 'integer']; }
}
