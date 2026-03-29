<?php

namespace Tests\Feature;

use App\Services\AIService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AIServiceTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_generates_course_titles_from_openai(): void
    {
        Http::preventStrayRequests();

        Http::fake([
            'api.openai.com/*' => Http::response([
                'choices' => [
                    [
                        'message' => [
                            'content' => json_encode([
                                'titles' => [
                                    'Introduction to Web Development',
                                    'Advanced CSS Techniques',
                                    'JavaScript Fundamentals',
                                ],
                            ]),
                        ],
                    ],
                ],
            ]),
        ]);

        $service = app(AIService::class);
        $titles = $service->generateCourseTitles('Web Development');

        $this->assertCount(3, $titles);
        $this->assertContains('Introduction to Web Development', $titles);
        $this->assertContains('Advanced CSS Techniques', $titles);
        $this->assertContains('JavaScript Fundamentals', $titles);
    }

    public function test_returns_empty_array_on_api_failure(): void
    {
        Http::preventStrayRequests();

        Http::fake([
            'api.openai.com/*' => Http::response('Internal Server Error', 500),
        ]);

        $service = app(AIService::class);
        $titles = $service->generateCourseTitles('Web Development');

        $this->assertEmpty($titles);
    }

    public function test_removes_duplicate_titles(): void
    {
        Http::preventStrayRequests();

        Http::fake([
            'api.openai.com/*' => Http::response([
                'choices' => [
                    [
                        'message' => [
                            'content' => json_encode([
                                'titles' => [
                                    'Same Title',
                                    'Same Title',
                                    'Different Title',
                                ],
                            ]),
                        ],
                    ],
                ],
            ]),
        ]);

        $service = app(AIService::class);
        $titles = $service->generateCourseTitles('General');

        $this->assertCount(2, $titles);
    }

    public function test_handles_unexpected_response_format(): void
    {
        Http::preventStrayRequests();

        Http::fake([
            'api.openai.com/*' => Http::response([
                'choices' => [
                    [
                        'message' => [
                            'content' => '{"not_titles": "something else"}',
                        ],
                    ],
                ],
            ]),
        ]);

        $service = app(AIService::class);
        $titles = $service->generateCourseTitles('Web Development');

        $this->assertEmpty($titles);
    }
}
