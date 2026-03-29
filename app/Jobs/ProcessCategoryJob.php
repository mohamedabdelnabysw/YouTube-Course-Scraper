<?php

namespace App\Jobs;

use App\Services\AIService;
use App\Services\PlaylistService;
use App\Services\YouTubeService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

class ProcessCategoryJob implements ShouldQueue
{
    use Queueable;

    /**
     * The number of times the job may be attempted.
     */
    public int $tries = 3;

    /**
     * The backoff strategy (seconds) between retries.
     *
     * @var array<int, int>
     */
    public array $backoff = [10, 30, 60];

    public function __construct(
        public string $category,
    ) {
    }

    /**
     * Execute the job.
     */
    public function handle(
        AIService $aiService,
        YouTubeService $youTubeService,
        PlaylistService $playlistService,
    ): void {
        Log::info('Processing category', ['category' => $this->category]);

        // $titles = $aiService->generateCourseTitles($this->category);
        $titles = [
            'ادارة الاعمال'
        ];

        if (empty($titles)) {
            Log::warning('No titles generated for category', ['category' => $this->category]);

            return;
        }

        Log::info('Generated course titles', [
            'category' => $this->category,
            'count' => count($titles),
        ]);

        foreach ($titles as $title) {
            $playlists = $youTubeService->searchPlaylists($title);

            foreach ($playlists as $playlist) {
                $playlist['category'] = $this->category;
                $playlistService->storePlaylist($playlist);
            }
        }

        Log::info('Finished processing category', ['category' => $this->category]);
    }

    /**
     * Handle a job failure.
     */
    public function failed(?Throwable $exception): void
    {
        Log::error('ProcessCategoryJob failed', [
            'category' => $this->category,
            'error' => $exception?->getMessage(),
        ]);
    }
}
