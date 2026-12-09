<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'actor_user_id',
        'event',
        'event_source',
        'user_name',
        'user_email',
        'user_role',
        'subject_type',
        'subject_id',
        'route_name',
        'method',
        'page_url',
        'ip_address',
        'user_agent',
        'browser',
        'operating_system',
        'device',
        'country',
        'region',
        'city',
        'latitude',
        'longitude',
        'session_key',
        'status_code',
        'duration_ms',
        'metadata',
        'created_at'
    ];
    protected function casts(): array
    {
        return ['metadata' => 'array', 'created_at' => 'datetime', 'latitude' => 'float', 'longitude' => 'float'];
    }
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_user_id');
    }
}
