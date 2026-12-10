<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AIErrorLog extends Model {protected $table='ai_error_logs';protected $fillable=['user_id','provider','model','error_type','message','http_status','request_id'];public function user(){return $this->belongsTo(User::class);}}
