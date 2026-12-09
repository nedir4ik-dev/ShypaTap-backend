<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AIDailyUsage extends Model
{
    protected $table = 'ai_daily_usages';
    protected $fillable = ['user_id', 'usage_date', 'requests'];
    protected function casts(): array
    {
        return ['usage_date' => 'date', 'requests' => 'integer'];
    }
}
