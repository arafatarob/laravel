<?php

namespace App\Services\AI;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use JsonException;
use RuntimeException;
use UnexpectedValueException;

class AiCaptionService
{
    /**
     * @param array{prompt: string, platform: string, tone?: string, language?: string, context?: string} $input
     * @return array{caption: string, hashtags: list<string>, provider: string, model: string}
     *
     * @throws JsonException
     */
    public function generate(array $input): array
    {
        $prompt = trim($input['prompt']);

        if ($prompt === '') {
            throw new InvalidArgumentException('A caption prompt is required.');
        }

        $provider = config('services.ai.provider', env('AI_PROVIDER', 'openai'));
        $model = config("services.{$provider}.model");
        $instruction = $this->buildPrompt($input);

        $content = match ($provider) {
            'openai' => $this->generateWithOpenAi($instruction, $model),
            'gemini' => $this->generateWithGemini($instruction, $model),
            default => throw new RuntimeException("Unsupported AI provider [{$provider}]."),
        };

        $result = json_decode($content, true, 512, JSON_THROW_ON_ERROR);

        if (! is_array($result) || ! is_string($result['caption'] ?? null) || ! is_array($result['hashtags'] ?? null)) {
            throw new UnexpectedValueException('The AI provider returned an invalid caption response.');
        }

        $hashtags = array_values(array_filter(
            array_map(static fn (mixed $tag): string => ltrim(trim((string) $tag), '#'), $result['hashtags']),
            static fn (string $tag): bool => $tag !== '',
        ));

        return [
            'caption' => trim($result['caption']),
            'hashtags' => $hashtags,
            'provider' => $provider,
            'model' => $model,
        ];
    }

    private function buildPrompt(array $input): string
    {
        $context = trim($input['context'] ?? '');

        return implode("\n", [
            'Write one original social media caption and up to 15 relevant hashtags.',
            'Return only a JSON object with exactly these keys: caption (string), hashtags (array of strings without #).',
            'Do not invent facts, offers, links, or claims that are not present in the request.',
            'Platform: '.$input['platform'],
            'Tone: '.($input['tone'] ?? 'friendly'),
            'Language: '.($input['language'] ?? 'English'),
            'Context: '.($context !== '' ? $context : 'Not provided'),
            'Request: '.trim($input['prompt']),
        ]);
    }

    private function generateWithOpenAi(string $prompt, string $model): string
    {
        $key = config('services.openai.key');

        if (! is_string($key) || $key === '') {
            throw new RuntimeException('OPENAI_API_KEY is not configured.');
        }

        $response = $this->request()
            ->withToken($key)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'response_format' => ['type' => 'json_object'],
                'messages' => [
                    ['role' => 'system', 'content' => 'You create accurate social media copy. Return valid JSON only.'],
                    ['role' => 'user', 'content' => $prompt],
                ],
            ])
            ->throw();

        $content = $response->json('choices.0.message.content');

        if (! is_string($content) || $content === '') {
            throw new UnexpectedValueException('OpenAI returned no caption content.');
        }

        return $content;
    }

    private function generateWithGemini(string $prompt, string $model): string
    {
        $key = config('services.gemini.key');

        if (! is_string($key) || $key === '') {
            throw new RuntimeException('GEMINI_API_KEY is not configured.');
        }

        $response = $this->request()
            ->withHeaders(['x-goog-api-key' => $key])
            ->post('https://generativelanguage.googleapis.com/v1beta/models/'.$model.':generateContent', [
                'generationConfig' => ['responseMimeType' => 'application/json'],
                'contents' => [[
                    'parts' => [['text' => $prompt]],
                ]],
            ])
            ->throw();

        $content = $response->json('candidates.0.content.parts.0.text');

        if (! is_string($content) || $content === '') {
            throw new UnexpectedValueException('Gemini returned no caption content.');
        }

        return $content;
    }

    private function request(): PendingRequest
    {
        return Http::acceptJson()->timeout(45)->retry(2, 500);
    }
}
