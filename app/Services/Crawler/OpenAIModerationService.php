<?php

namespace App\Services\Crawler;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class OpenAIModerationService
{
    public function moderate(array $article): array
    {
        $apiKey = config('services.openai.api_key');
        if (blank($apiKey)) {
            return [
                'approved' => true,
                'reason' => 'OpenAI API key chưa được cấu hình nên bỏ qua bước kiểm duyệt.',
            ];
        }

        $model = config('services.openai.model', 'gpt-5.5-mini');
        $payload = [
            'model' => $model,
            'input' => [
                [
                    'role' => 'system',
                    'content' => [
                        [
                            'type' => 'input_text',
                            'text' => 'Bạn là bộ lọc kiểm duyệt nội dung cho blog. Chỉ trả về JSON hợp lệ, không thêm giải thích bên ngoài JSON.',
                        ],
                    ],
                ],
                [
                    'role' => 'user',
                    'content' => [
                        [
                            'type' => 'input_text',
                            'text' => json_encode([
                                'title' => $article['title'] ?? '',
                                'summary' => $article['summary'] ?? '',
                                'content' => $article['content'] ?? '',
                                'source_url' => $article['source_url'] ?? '',
                            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                        ],
                    ],
                ],
            ],
            'text' => [
                'format' => [
                    'type' => 'json_schema',
                    'name' => 'crawler_moderation',
                    'schema' => [
                        'type' => 'object',
                        'properties' => [
                            'approved' => ['type' => 'boolean'],
                            'reason' => ['type' => 'string'],
                        ],
                        'required' => ['approved', 'reason'],
                        'additionalProperties' => false,
                    ],
                ],
            ],
            'max_output_tokens' => 200,
        ];

        $response = Http::timeout(30)
            ->withToken($apiKey)
            ->acceptJson()
            ->post('https://api.openai.com/v1/responses', $payload);

        if (! $response->successful()) {
            $body = $response->json();
            $errorCode = data_get($body, 'error.code');
            $errorMessage = data_get($body, 'error.message', $response->body());

            if ($errorCode === 'model_not_found') {
                Log::warning('OpenAI moderation model not found, falling back to allow crawl.', [
                    'model' => $model,
                    'message' => $errorMessage,
                ]);

                return [
                    'approved' => true,
                    'reason' => 'Bỏ qua kiểm duyệt do model OpenAI chưa khả dụng: ' . $model,
                ];
            }

            Log::warning('OpenAI moderation request failed, falling back to allow crawl.', [
                'model' => $model,
                'message' => $errorMessage,
            ]);

            return [
                'approved' => true,
                'reason' => 'Bỏ qua kiểm duyệt do lỗi OpenAI.',
            ];
        }

        $data = $response->json();
        $json = $data['output_text'] ?? null;

        if (blank($json)) {
            $json = data_get($data, 'output.0.content.0.text');
        }

        if (blank($json)) {
            return [
                'approved' => true,
                'reason' => 'Bỏ qua kiểm duyệt do OpenAI trả về rỗng.',
            ];
        }

        $decoded = json_decode($json, true);
        if (! is_array($decoded) || ! array_key_exists('approved', $decoded) || ! array_key_exists('reason', $decoded)) {
            return [
                'approved' => true,
                'reason' => 'Bỏ qua kiểm duyệt do OpenAI trả về JSON không hợp lệ.',
            ];
        }

        return [
            'approved' => (bool) $decoded['approved'],
            'reason' => (string) $decoded['reason'],
        ];
    }
}
