<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class YouTubeService
{
    /**
     * Search YouTube for playlists matching the given query.
     *
     * @return array<int, array{playlist_id: string, title: string, description: string, thumbnail: string, channel_name: string}>
     */
    public function searchPlaylists(string $query): array
    {
        $response = Http::get('https://www.googleapis.com/youtube/v3/search', [
            'part' => 'snippet',
            'q' => $query,
            'type' => 'playlist',
            'maxResults' => 2,
            'key' => config('services.youtube.api_key'),
        ]);

        if ($response->failed()) {
            Log::error('YouTube API request failed', [
                'query' => $query,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return [];
        }

        $items = $response->json('items', []);

        return collect($items)
            ->map(fn(array $item): array => [
                'playlist_id' => $item['id']['playlistId'] ?? '',
                'title' => $item['snippet']['title'] ?? '',
                'description' => $item['snippet']['description'] ?? '',
                'thumbnail' => $item['snippet']['thumbnails']['high']['url']
                    ?? $item['snippet']['thumbnails']['medium']['url']
                    ?? $item['snippet']['thumbnails']['default']['url']
                    ?? null,
                'channel_name' => $item['snippet']['channelTitle'] ?? '',
            ])
            ->filter(fn(array $playlist): bool => $playlist['playlist_id'] !== '')
            ->values()
            ->all();
    }
}
