<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ai_consents', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->timestamp('accepted_at')->nullable();
            $t->timestamp('revoked_at')->nullable();
            $t->string('policy_version', 30)->default('2026-12-09');
            $t->timestamps();
        });
        Schema::create('ai_conversations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('title', 160)->default('Täze söhbet');
            $t->string('language', 5)->default('tk');
            $t->timestamps();
            $t->index(['user_id', 'updated_at']);
        });
        Schema::create('ai_messages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('conversation_id')->constrained('ai_conversations')->cascadeOnDelete();
            $t->string('sender_type', 20);
            $t->longText('message');
            $t->json('metadata')->nullable();
            $t->timestamps();
            $t->index(['conversation_id', 'id']);
        });
        Schema::create('ai_daily_usages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->date('usage_date');
            $t->unsignedInteger('requests')->default(0);
            $t->timestamps();
            $t->unique(['user_id', 'usage_date']);
        });
        foreach (['ai_enabled' => '1', 'ai_daily_limit' => '10', 'ai_model' => 'openrouter/free'] as $key => $value) DB::table('settings')->updateOrInsert(['key' => $key], ['value' => $value, 'updated_at' => now(), 'created_at' => now()]);
    }
    public function down(): void
    {
        Schema::dropIfExists('ai_daily_usages');
        Schema::dropIfExists('ai_messages');
        Schema::dropIfExists('ai_conversations');
        Schema::dropIfExists('ai_consents');
        DB::table('settings')->whereIn('key', ['ai_enabled', 'ai_daily_limit', 'ai_model'])->delete();
    }
};
