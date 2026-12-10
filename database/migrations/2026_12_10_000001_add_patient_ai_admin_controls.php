<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up(): void {
  Schema::create('ai_user_limits', function(Blueprint $t){$t->id();$t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();$t->unsignedInteger('daily_limit');$t->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();$t->timestamps();});
  Schema::create('ai_error_logs', function(Blueprint $t){$t->id();$t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();$t->string('provider',40)->default('openrouter');$t->string('model',180)->nullable();$t->string('error_type',100)->nullable();$t->text('message');$t->unsignedSmallInteger('http_status')->nullable();$t->string('request_id',120)->nullable();$t->timestamps();$t->index(['created_at','user_id']);});
  DB::table('settings')->updateOrInsert(['key'=>'ai_model'],['value'=>'meta-llama/llama-3.3-70b-instruct:free','updated_at'=>now(),'created_at'=>now()]);
  DB::table('permissions')->updateOrInsert(['name'=>'ai.manage'],['group'=>'system','description'=>'AI sazlamalaryny dolandyrmak','updated_at'=>now(),'created_at'=>now()]);
  $permissionId=DB::table('permissions')->where('name','ai.manage')->value('id');
  $roleIds=DB::table('roles')->whereIn('slug',['superadmin','super_admin'])->pluck('id');
  foreach($roleIds as $roleId) DB::table('permission_role')->updateOrInsert(['permission_id'=>$permissionId,'role_id'=>$roleId],['created_at'=>now(),'updated_at'=>now()]);
 }
 public function down(): void {Schema::dropIfExists('ai_error_logs');Schema::dropIfExists('ai_user_limits');DB::table('permissions')->where('name','ai.manage')->delete();}
};
