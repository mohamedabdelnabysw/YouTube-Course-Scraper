<?php

namespace Tests\Feature;

use App\Jobs\ProcessCategoryJob;
use App\Models\Playlist;
use App\Services\AIService;
use App\Services\PlaylistService;
use App\Services\YouTubeService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class PlaylistControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_index_page_renders_successfully(): void
    {
        $response = $this->get(route('playlists.index'));

        $response->assertStatus(200);
        $response->assertSee('Start Fetching');
        $response->assertSee('Categories');
    }

    public function test_index_page_displays_existing_playlists(): void
    {
        $playlist = Playlist::factory()->create([
            'title' => 'Laravel for Beginners',
            'channel_name' => 'Laracasts',
        ]);

        $response = $this->get(route('playlists.index'));

        $response->assertStatus(200);
        $response->assertSee('Laravel for Beginners');
        $response->assertSee('Laracasts');
    }

    public function test_fetch_requires_categories(): void
    {
        $response = $this->post(route('playlists.fetch'), []);

        $response->assertSessionHasErrors('categories');
    }

    public function test_fetch_rejects_empty_categories(): void
    {
        $response = $this->post(route('playlists.fetch'), [
            'categories' => '',
        ]);

        $response->assertSessionHasErrors('categories');
    }

    public function test_fetch_dispatches_jobs_for_each_category(): void
    {
        Queue::fake();

        $response = $this->post(route('playlists.fetch'), [
            'categories' => "Web Development\nMachine Learning\nData Science",
        ]);

        $response->assertRedirect(route('playlists.index'));
        $response->assertSessionHas('success');

        Queue::assertPushed(ProcessCategoryJob::class, 3);
        Queue::assertPushed(ProcessCategoryJob::class, function (ProcessCategoryJob $job): bool {
            return $job->category === 'Web Development';
        });
        Queue::assertPushed(ProcessCategoryJob::class, function (ProcessCategoryJob $job): bool {
            return $job->category === 'Machine Learning';
        });
        Queue::assertPushed(ProcessCategoryJob::class, function (ProcessCategoryJob $job): bool {
            return $job->category === 'Data Science';
        });
    }

    public function test_fetch_deduplicates_categories(): void
    {
        Queue::fake();

        $this->post(route('playlists.fetch'), [
            'categories' => "Web Development\nWeb Development\nWeb Development",
        ]);

        Queue::assertPushed(ProcessCategoryJob::class, 1);
    }

    public function test_fetch_trims_whitespace_from_categories(): void
    {
        Queue::fake();

        $this->post(route('playlists.fetch'), [
            'categories' => "  Web Development  \n  \n  Data Science  ",
        ]);

        Queue::assertPushed(ProcessCategoryJob::class, 2);
        Queue::assertPushed(ProcessCategoryJob::class, function (ProcessCategoryJob $job): bool {
            return $job->category === 'Web Development';
        });
        Queue::assertPushed(ProcessCategoryJob::class, function (ProcessCategoryJob $job): bool {
            return $job->category === 'Data Science';
        });
    }

    public function test_process_category_job_stores_playlists(): void
    {
        Http::preventStrayRequests();

        Http::fake([
            'api.openai.com/*' => Http::response([
                'choices' => [
                    [
                        'message' => [
                            'content' => json_encode([
                                'titles' => ['Learn Laravel from Scratch', 'Advanced PHP Patterns'],
                            ]),
                        ],
                    ],
                ],
            ]),
            'www.googleapis.com/youtube/v3/search*' => Http::response([
                'items' => [
                    [
                        'id' => ['playlistId' => 'PLtest123'],
                        'snippet' => [
                            'title' => 'Laravel Tutorial Playlist',
                            'description' => 'A great playlist',
                            'thumbnails' => [
                                'high' => ['url' => 'https://img.youtube.com/vi/test/hq.jpg'],
                            ],
                            'channelTitle' => 'TestChannel',
                        ],
                    ],
                ],
            ]),
        ]);

        $job = new ProcessCategoryJob('Web Development');
        $job->handle(
            app(AIService::class),
            app(YouTubeService::class),
            app(PlaylistService::class),
        );

        $this->assertDatabaseHas('playlists', [
            'playlist_id' => 'PLtest123',
            'title' => 'Laravel Tutorial Playlist',
            'channel_name' => 'TestChannel',
            'category' => 'Web Development',
        ]);
    }

    public function test_duplicate_playlists_are_not_created(): void
    {
        Playlist::factory()->create(['playlist_id' => 'PLexisting123']);

        Http::preventStrayRequests();

        Http::fake([
            'api.openai.com/*' => Http::response([
                'choices' => [
                    [
                        'message' => [
                            'content' => json_encode([
                                'titles' => ['Some Course Title'],
                            ]),
                        ],
                    ],
                ],
            ]),
            'www.googleapis.com/youtube/v3/search*' => Http::response([
                'items' => [
                    [
                        'id' => ['playlistId' => 'PLexisting123'],
                        'snippet' => [
                            'title' => 'Updated Title',
                            'description' => 'Updated description',
                            'thumbnails' => [
                                'default' => ['url' => 'https://img.youtube.com/vi/test/default.jpg'],
                            ],
                            'channelTitle' => 'UpdatedChannel',
                        ],
                    ],
                ],
            ]),
        ]);

        $job = new ProcessCategoryJob('Data Science');
        $job->handle(
            app(AIService::class),
            app(YouTubeService::class),
            app(PlaylistService::class),
        );

        $this->assertDatabaseCount('playlists', 1);
        $this->assertDatabaseHas('playlists', [
            'playlist_id' => 'PLexisting123',
            'title' => 'Updated Title',
        ]);
    }
}
