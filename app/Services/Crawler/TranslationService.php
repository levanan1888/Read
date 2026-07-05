<?php

namespace App\Services\Crawler;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TranslationService
{
    public function translate(array $article): array
    {
        $apiKey = config('services.openai.api_key');
        if (blank($apiKey)) {
            return $article;
        }

        $model = config('services.openai.model', 'gpt-4o-mini');
        $payload = [
            'model' => $model,
            'input' => [
                [
                    'role' => 'system',
                    'content' => [[
                        'type' => 'input_text',
                        'text' => 'Dịch bài viết sang tiếng Việt tự nhiên cho blog cá nhân. Giữ nguyên ý, giữ HTML cơ bản như p, h1-h6, ul, ol, li, blockquote, pre, code, strong, em, a, img. Chỉ trả về JSON hợp lệ.',
                    ]],
                ],
                [
                    'role' => 'user',
                    'content' => [[
                        'type' => 'input_text',
                        'text' => json_encode($article, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                    ]],
                ],
            ],
            'text' => [
                'format' => [
                    'type' => 'json_schema',
                    'name' => 'crawler_translation',
                    'schema' => [
                        'type' => 'object',
                        'properties' => [
                            'title' => ['type' => 'string'],
                            'summary' => ['type' => 'string'],
                            'content' => ['type' => 'string'],
                            'image' => ['type' => 'string'],
                        ],
                        'required' => ['title', 'summary', 'content', 'image'],
                        'additionalProperties' => false,
                    ],
                ],
            ],
            'max_output_tokens' => 1500,
        ];

        $response = Http::timeout(45)->withToken($apiKey)->acceptJson()->post('https://api.openai.com/v1/responses', $payload);
        if (! $response->successful()) {
            Log::warning('OpenAI translation failed, using original article.', ['body' => $response->body()]);
            return $article;
        }

        $data = $response->json();
        $json = $data['output_text'] ?? data_get($data, 'output.0.content.0.text');
        $decoded = json_decode((string) $json, true);

        if (! is_array($decoded)) {
            return $article;
        }

        return array_merge($article, array_filter([
            'title' => $decoded['title'] ?? null,
            'summary' => $decoded['summary'] ?? null,
            'content' => $decoded['content'] ?? null,
            'image' => $decoded['image'] ?? null,
        ]));
    }
}
