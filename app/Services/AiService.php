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
            'q' => 'rage room smash session pittsburgh fracturehaus',
            'a' => 'Fracturehaus books Pittsburgh smash sessions. Call (412) 555-0156 or use the contact form.',
        ],
        [
            'q' => 'duo room two person smash',
            'a' => 'Duo rooms share kit inventory on one timed booking.',
        ],
        [
            'q' => 'group smash package birthday',
            'a' => 'Group packages lock rooms and themed kits for parties.',
        ],
        [
            'q' => 'themed smash kit electronics glass',
            'a' => 'Themed kits include electronics, glass, or office items.',
        ],
        [
            'q' => 'private buyout exclusive venue',
            'a' => 'Private buyouts schedule multi-room resets and hosts.',
        ],
        [
            'q' => 'corporate stress night team',
            'a' => 'Corporate nights include hosted briefings and facilitation.',
        ],
        [
            'q' => 'cranberry monroeville western pennsylvania',
            'a' => 'We serve Pittsburgh, Cranberry, Monroeville, and Western PA.',
        ],
        [
            'q' => 'pricing packages booking',
            'a' => 'Ask about packages during booking; staff note scope on the session job.',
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
            'blog' => "Write a concise SEO blog post outline and intro for rage rooms / smash room venues about: {$prompt}",
            'description' => "Write a compelling service description for rage room package: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a rage room SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this rage room operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Fracturehaus Rage Room. We book smash sessions and group packages in Pittsburgh. Ask about booking - or call (412) 555-0156.';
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
                        'content' => 'You are the Fracturehaus Rage Room assistant for a Pittsburgh, PA rage room. Be concise about sessions, PPE, packages, and safety. Never invent waiver exceptions or encourage unsafe smash behavior.',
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
                            ['text' => "You are the Fracturehaus Rage Room assistant for a Pittsburgh, PA rage room. Be concise about sessions, PPE, packages, and safety. Never invent waiver exceptions or encourage unsafe smash behavior.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}