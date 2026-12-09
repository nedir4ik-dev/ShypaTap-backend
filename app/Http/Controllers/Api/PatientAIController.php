<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AIConsent;
use App\Models\AIConversation;
use App\Models\AIDailyUsage;
use App\Models\AIMessage;
use App\Models\Setting;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PatientAIController extends Controller
{
    private function setting(string $key, string $default): string
    {
        return (string)(Setting::where('key', $key)->value('value') ?? $default);
    }
    private function allowed(Request $r): void
    {
        abort_unless($r->user()?->hasRole('patient'), 403, 'Bu hyzmat diňe hassalar üçin elýeterlidir.');
        abort_if($this->setting('ai_enabled', '1') !== '1', 503, 'AI hyzmaty häzir öçürilen.');
    }
    private function consented(int $id): bool
    {
        return AIConsent::where('user_id', $id)->whereNotNull('accepted_at')->whereNull('revoked_at')->exists();
    }
    public function status(Request $r)
    {
        $this->allowed($r);
        $used = (int)(AIDailyUsage::where('user_id', $r->user()->id)->whereDate('usage_date', now()->toDateString())->value('requests') ?? 0);
        $limit = max(1, (int)$this->setting('ai_daily_limit', '10'));
        return response()->json(['enabled' => true, 'consented' => $this->consented($r->user()->id), 'daily_limit' => $limit, 'used' => $used, 'remaining' => max(0, $limit - $used)]);
    }
    public function acceptConsent(Request $r)
    {
        $this->allowed($r);
        $r->validate(['accepted' => 'required|accepted']);
        AIConsent::updateOrCreate(['user_id' => $r->user()->id], ['accepted_at' => now(), 'revoked_at' => null, 'policy_version' => '2026-12-09']);
        return response()->json(['consented' => true]);
    }
    public function revokeConsent(Request $r)
    {
        $this->allowed($r);
        AIConsent::where('user_id', $r->user()->id)->update(['revoked_at' => now()]);
        return response()->json(['message' => 'AI razylygy ýatyryldy.']);
    }
    public function conversations(Request $r)
    {
        $this->allowed($r);
        abort_unless($this->consented($r->user()->id), 403);
        return response()->json(['data' => AIConversation::where('user_id', $r->user()->id)->latest('updated_at')->limit(50)->get(['id', 'title', 'language', 'created_at', 'updated_at'])]);
    }
    public function createConversation(Request $r)
    {
        $this->allowed($r);
        abort_unless($this->consented($r->user()->id), 403);
        $d = $r->validate(['language' => 'nullable|in:tk,ru,en']);
        return response()->json(['data' => AIConversation::create(['user_id' => $r->user()->id, 'language' => $d['language'] ?? 'tk'])], 201);
    }
    public function showConversation(Request $r, AIConversation $conversation)
    {
        $this->allowed($r);
        abort_unless($conversation->user_id === $r->user()->id, 404);
        return response()->json(['data' => $conversation->load(['messages' => fn($q) => $q->orderBy('id')])]);
    }
    public function deleteConversation(Request $r, AIConversation $conversation)
    {
        $this->allowed($r);
        abort_unless($conversation->user_id === $r->user()->id, 404);
        $conversation->delete();
        return response()->json(['message' => 'Söhbet pozuldy.']);
    }
    public function streamMessage(Request $r, AIConversation $conversation): StreamedResponse
    {
        $this->allowed($r);
        abort_unless($conversation->user_id === $r->user()->id, 404);
        abort_unless($this->consented($r->user()->id), 403, 'AI razylygy gerek.');
        $d = $r->validate(['message' => 'required|string|min:1|max:4000']);
        $key = config('services.openrouter.key');
        abort_if(!$key, 503, 'OpenRouter API key sazlanmady.');
        $limit = max(1, (int)$this->setting('ai_daily_limit', '10'));
        DB::transaction(function () use ($r, $limit) {
            $row = AIDailyUsage::firstOrCreate(['user_id' => $r->user()->id, 'usage_date' => now()->toDateString()], ['requests' => 0]);
            $row = AIDailyUsage::whereKey($row->id)->lockForUpdate()->first();
            abort_if($row->requests >= $limit, 429, 'Günlük AI sorag çägiňize ýetdi.');
            $row->increment('requests');
        });
        AIMessage::create(['conversation_id' => $conversation->id, 'sender_type' => 'user', 'message' => $d['message']]);
        if ($conversation->messages()->count() === 1) $conversation->update(['title' => mb_substr($d['message'], 0, 70)]);
        $history = $conversation->messages()->latest('id')->limit(12)->get()->reverse()->map(fn($m) => ['role' => $m->sender_type === 'assistant' ? 'assistant' : 'user', 'content' => $m->message])->values()->all();
        $lang = $conversation->language ?: 'tk';
        $system = "You are ShypaTap Patient AI Assistant. Reply in the user's language (Turkmen, Russian, or English). Give general health information only. Never diagnose, prescribe medicine or dosage, or claim certainty. For severe breathing difficulty, chest pain, stroke signs, severe bleeding or loss of consciousness, advise contacting local emergency services immediately. Do not claim access to medical records. Be concise and empathetic. Interface language: {$lang}.";
        $payload = ['model' => $this->setting('ai_model', 'openrouter/free'), 'stream' => true, 'messages' => array_merge([['role' => 'system', 'content' => $system]], $history), 'temperature' => 0.4, 'max_tokens' => 900];
        return response()->stream(function () use ($payload, $key, $conversation) {
            $answer = '';
            try {
                $client = new Client(['timeout' => 120, 'connect_timeout' => 15]);
                $res = $client->post('https://openrouter.ai/api/v1/chat/completions', ['headers' => ['Authorization' => 'Bearer ' . $key, 'Content-Type' => 'application/json', 'Accept' => 'text/event-stream', 'HTTP-Referer' => config('services.openrouter.referer'), 'X-Title' => config('services.openrouter.title')], 'json' => $payload, 'stream' => true]);
                $body = $res->getBody();
                $buffer = '';
                while (!$body->eof()) {
                    $buffer .= $body->read(1024);
                    while (($pos = strpos($buffer, "\n")) !== false) {
                        $line = trim(substr($buffer, 0, $pos));
                        $buffer = substr($buffer, $pos + 1);
                        if (!str_starts_with($line, 'data:')) continue;
                        $raw = trim(substr($line, 5));
                        if ($raw === '[DONE]') continue;
                        $j = json_decode($raw, true);
                        $delta = $j['choices'][0]['delta']['content'] ?? '';
                        if (is_string($delta) && $delta !== '') {
                            $answer .= $delta;
                            echo 'data: ' . json_encode(['delta' => $delta], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) . "\n\n";
                            @ob_flush();
                            flush();
                        }
                    }
                }
                if ($answer !== '') AIMessage::create(['conversation_id' => $conversation->id, 'sender_type' => 'assistant', 'message' => $answer]);
                $conversation->touch();
                echo 'data: ' . json_encode(['done' => true]) . "\n\n";
            } catch (\Throwable $e) {
                report($e);
                echo 'data: ' . json_encode(['error' => 'AI häzir jogap berip bilmedi. Täzeden synanyşyň.']) . "\n\n";
            }
            @ob_flush();
            flush();
        }, 200, ['Content-Type' => 'text/event-stream', 'Cache-Control' => 'no-cache, no-transform', 'X-Accel-Buffering' => 'no']);
    }
}
