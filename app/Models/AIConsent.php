<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AIConsent extends Model
{
    protected $table = 'ai_consents';
    protected $fillable = ['user_id', 'accepted_at', 'revoked_at', 'policy_version'];
    protected function casts(): array
    {
        return ['accepted_at' => 'datetime', 'revoked_at' => 'datetime'];
    }
}
