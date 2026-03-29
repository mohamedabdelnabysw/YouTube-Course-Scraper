<?php

namespace Tests\Feature;

use App\Services\YouTubeService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class YouTubeServiceTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_returns_playlists_from_youtube_api(): void
    {
        Http::preventStrayRequests();

        Http::fake([
            'www.googleapis.com/youtube/v3/search*' => Http::response([
                'items' => [
                    [
                        'id' => ['playlistId' => 'PLabc123'],
                        'snippet' => [
                            'title' => 'Learn PHP',
                            'description' => 'PHP tutorial playlist',
                            'thumbnails' => [
                                'high' => ['url' => 'https://img.youtube.com/high.jpg'],
                                'medium' => ['url' => 'https://img.youtube.com/medium.jpg'],
                                'default' => ['url' => 'https://img.youtube.com/default.jpg'],
                            ],
                            'channelTitle' => 'PHP Academy',
                        ],
                    ],
                    [
                        'id' => ['playlistId' => 'PLdef456'],
                        'snippet' => [
                            'title' => 'PHP Mastery',
                            'description' => 'Advanced PHP',
                            'thumbnails' => [
                                'default' => ['url' => 'https://img.youtube.com/default2.jpg'],
                            ],
                            'channelTitle' => 'Code School',
                        ],
                    ],
                ],
            ]),
        ]);

        $service = app(YouTubeService::class);
        $playlists = $service->searchPlaylists('PHP tutorials');

        $this->assertCount(2, $playlists);

        $this->assertEquals('PLabc123', $playlists[0]['playlist_id']);
        $this->assertEquals('Learn PHP', $playlists[0]['title']);
        $this->assertEquals('https://img.youtube.com/high.jpg', $playlists[0]['thumbnail']);
        $this->assertEquals('PHP Academy', $playlists[0]['channel_name']);

        $this->assertEquals('PLdef456', $playlists[1]['playlist_id']);
    }

    public function test_returns_empty_array_on_api_failure(): void
    {
        Http::preventStrayRequests();

        Http::fake([
            'www.googleapis.com/youtube/v3/search*' => Http::response('Forbidden', 403),
        ]);

        $service = app(YouTubeService::class);
        $playlists = $service->searchPlaylists('something');

        $this->assertEmpty($playlists);
    }

    public function test_filters_items_without_playlist_id(): void
    {
        Http::preventStrayRequests();

        Http::fake([
            'www.googleapis.com/youtube/v3/search*' => Http::response([
                'items' => [
                    [
                        'id' => [],
                        'snippet' => [
                            'title' => 'No ID Playlist',
                            'description' => '',
                            'thumbnails' => [],
                            'channelTitle' => 'Some Channel',
                        ],
                    ],
                ],
            ]),
        ]);

        $service = app(YouTubeService::class);
        $playlists = $service->searchPlaylists('test');

        $this->assertEmpty($playlists);
    }
}
