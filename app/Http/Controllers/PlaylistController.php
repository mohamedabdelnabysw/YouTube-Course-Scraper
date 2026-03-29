<?php

namespace App\Http\Controllers;

use App\Http\Requests\FetchPlaylistsRequest;
use App\Jobs\ProcessCategoryJob;
use App\Models\Playlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PlaylistController extends Controller
{
    /**
     * Display the categories form and existing playlists.
     */
    public function index(Request $request): View
    {
        $activeCategory = $request->query('category');

        $categoryCounts = Playlist::query()
            ->selectRaw('category, count(*) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->pluck('total', 'category');

        $query = Playlist::query()->orderByDesc('id');

        if ($activeCategory) {
            $query->where('category', $activeCategory);
        }

        $playlists = $query->paginate(8)->withQueryString();

        return view('playlists.index', [
            'playlists' => $playlists,
            'categoryCounts' => $categoryCounts,
            'activeCategory' => $activeCategory,
            'totalCount' => Playlist::count(),
        ]);
    }

    /**
     * Dispatch a job per category to fetch playlists.
     */
    public function fetch(FetchPlaylistsRequest $request): RedirectResponse
    {
        $categories = $request->categories();
        Log::info(print_r($categories, true));

        foreach ($categories as $category) {
            ProcessCategoryJob::dispatch($category);
        }

        return redirect()
            ->route('playlists.index')
            ->with('success', count($categories) . ' category job(s) queued for processing.');
    }

    /**
     * Return the current playlist count (used for polling).
     */
    public function count(): JsonResponse
    {
        return response()->json([
            'count' => Playlist::count(),
        ]);
    }
}
