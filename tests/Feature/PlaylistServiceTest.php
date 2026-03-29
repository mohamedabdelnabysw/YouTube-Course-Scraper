<?php

namespace Tests\Feature;

use App\Models\Playlist;
use App\Services\PlaylistService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PlaylistServiceTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_stores_a_new_playlist(): void
    {
        $service = app(PlaylistService::class);

        $playlist = $service->storePlaylist([
            'playlist_id' => 'PLnew123',
            'title' => 'New Course',
            'description' => 'A new playlist',
            'thumbnail' => 'https://example.com/thumb.jpg',
            'channel_name' => 'Test Channel',
            'category' => 'Testing',
        ]);

        $this->assertDatabaseHas('playlists', [
            'playlist_id' => 'PLnew123',
            'title' => 'New Course',
            'category' => 'Testing',
        ]);

        $this->assertInstanceOf(Playlist::class, $playlist);
    }

    public function test_updates_existing_playlist_on_duplicate_playlist_id(): void
    {
        $service = app(PlaylistService::class);

        $service->storePlaylist([
            'playlist_id' => 'PLdup123',
            'title' => 'Original Title',
            'channel_name' => 'Original Channel',
            'category' => 'Original',
        ]);

        $service->storePlaylist([
            'playlist_id' => 'PLdup123',
            'title' => 'Updated Title',
            'channel_name' => 'Updated Channel',
            'category' => 'Updated',
        ]);

        $this->assertDatabaseCount('playlists', 1);
        $this->assertDatabaseHas('playlists', [
            'playlist_id' => 'PLdup123',
            'title' => 'Updated Title',
            'channel_name' => 'Updated Channel',
        ]);
    }

    public function test_store_many_stores_multiple_playlists(): void
    {
        $service = app(PlaylistService::class);

        $result = $service->storeMany([
            [
                'playlist_id' => 'PL001',
                'title' => 'First',
                'channel_name' => 'Ch1',
                'category' => 'Cat1',
            ],
            [
                'playlist_id' => 'PL002',
                'title' => 'Second',
                'channel_name' => 'Ch2',
                'category' => 'Cat2',
            ],
        ]);

        $this->assertCount(2, $result);
        $this->assertDatabaseCount('playlists', 2);
    }
}
