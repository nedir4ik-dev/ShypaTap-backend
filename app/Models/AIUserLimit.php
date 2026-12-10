<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AIUserLimit extends Model {protected $table='ai_user_limits';protected $fillable=['user_id','daily_limit','updated_by'];protected function casts():array{return ['daily_limit'=>'integer'];}}
