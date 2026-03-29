<?php

use App\Http\Controllers\PlaylistController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PlaylistController::class, 'index'])->name('playlists.index');
Route::post('/fetch', [PlaylistController::class, 'fetch'])->name('playlists.fetch');
Route::get('/playlists/count', [PlaylistController::class, 'count'])->name('playlists.count');
