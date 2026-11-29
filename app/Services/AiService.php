<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'veterinary emergency hospital seattle 24/7 triage',
            'a' => 'Nightbay runs emergency triage, critical stabilization, overnight ICU, trauma windows, toxicology paths, and primary callbacks across Puget Sound.',
        ],
        [
            'q' => 'emergency triage acuity oxygen',
            'a' => 'Nightbay stores acuity, vitals, and oxygen notes on the triage board.',
        ],
        [
            'q' => 'overnight icu family updates',
            'a' => 'ICU jobs attach round times and callback windows.',
        ],
        [
            'q' => 'toxicology path ingestion exposure',
            'a' => 'Tox jobs store agent notes and decontamination steps.',
        ],
        [
            'q' => 'seattle bellevue tacoma service area',
            'a' => 'We serve Seattle, Bellevue, Tacoma, and Puget Sound.',
        ],
        [
            'q' => 'cost price emergency triage estimate',
            'a' => 'Fees depend on acuity and interventions. Nightbay quotes after triage.',
        ],
        [
            'q' => 'whatsapp emergency hospital status',
            'a' => 'Message Nightbay on WhatsApp or call (206) 555-0962 for triage or ICU status.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise blog post outline and intro for a veterinary emergency hospital about: {$prompt}",
            'description' => "Write a compelling service description for a veterinary emergency hospital: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a veterinary emergency hospital ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this veterinary emergency hospital operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Nightbay Vet Emergency. We run Seattle 24/7 triage, stabilization, and ICU. Ask about status - or call (206) 555-0962.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Nightbay Vet Emergency assistant for a Seattle, WA veterinary emergency hospital. Be concise about triage, ICU, and overnight care. Never invent diagnoses; urge calling triage for true emergencies.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Nightbay Vet Emergency assistant for a Seattle, WA veterinary emergency hospital. Be concise about triage, ICU, and overnight care. Never invent diagnoses; urge calling triage for true emergencies.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
