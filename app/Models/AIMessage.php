<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AIMessage extends Model
{
    protected $table = 'ai_messages';
    protected $fillable = ['conversation_id', 'sender_type', 'message', 'metadata'];
    protected function casts(): array
    {
        return ['metadata' => 'array'];
    }
}
