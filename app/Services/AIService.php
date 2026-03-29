<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIService
{
    /**
     * Generate educational course titles for a given category using OpenAI.
     *
     * @return array<int, string>
     */
    public function generateCourseTitles(string $category): array
    {
        $response = Http::withToken(config('services.openai.api_key'))
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'temperature' => 0.8,
                'response_format' => ['type' => 'json_object'],
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are an expert educational content curator. '
                            . 'Respond with a JSON object containing a "titles" array.',
                    ],
                    [
                        'role' => 'user',
                        'content' => "Generate 15 unique, realistic educational course titles for the category: \"{$category}\". "
                            . 'Each title should sound like an actual online course or YouTube playlist. '
                            . 'Return a JSON object with a "titles" key containing an array of strings. '
                            . 'Do not include numbering or prefixes.',
                    ],
                ],
            ]);

        if ($response->failed()) {
            Log::error('OpenAI API request failed', [
                'category' => $category,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return [];
        }

        $content = $response->json('choices.0.message.content', '{}');

        /** @var array{titles?: array<int, string>} $decoded */
        $decoded = json_decode($content, true);

        $titles = $decoded['titles'] ?? [];

        if (!is_array($titles)) {
            Log::warning('OpenAI returned unexpected format', [
                'category' => $category,
                'content' => $content,
            ]);

            return [];
        }

        return array_values(array_unique($titles));
    }
}
