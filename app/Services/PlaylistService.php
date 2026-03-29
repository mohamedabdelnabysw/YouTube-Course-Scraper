<?php

namespace App\Services;

use App\Models\Playlist;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class PlaylistService
{
    /**
     * Store a single playlist, upserting by playlist_id to avoid duplicates.
     *
     * @param  array{playlist_id: string, title: string, description?: string, thumbnail?: string, channel_name: string, category: string}  $data
     */
    public function storePlaylist(array $data): Playlist
    {
        return Playlist::updateOrCreate(
            ['playlist_id' => $data['playlist_id']],
            [
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'thumbnail' => $data['thumbnail'] ?? null,
                'channel_name' => $data['channel_name'],
                'category' => $data['category'],
            ]
        );
    }

    /**
     * Store multiple playlists, skipping duplicates.
     *
     * @param  array<int, array{playlist_id: string, title: string, description?: string, thumbnail?: string, channel_name: string, category: string}>  $playlistsData
     * @return Collection<int, Playlist>
     */
    public function storeMany(array $playlistsData): Collection
    {
        $stored = collect();

        foreach ($playlistsData as $data) {
            try {
                $stored->push($this->storePlaylist($data));
            } catch (\Throwable $e) {
                Log::warning('Failed to store playlist', [
                    'playlist_id' => $data['playlist_id'] ?? 'unknown',
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $stored;
    }
}
