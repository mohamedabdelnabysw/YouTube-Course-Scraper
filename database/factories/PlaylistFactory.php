<?php

namespace Database\Factories;

use App\Models\Playlist;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Playlist>
 */
class PlaylistFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'playlist_id' => 'PL'.fake()->unique()->regexify('[A-Za-z0-9]{32}'),
            'title' => fake()->sentence(4),
            'description' => fake()->optional()->paragraph(),
            'thumbnail' => fake()->imageUrl(320, 180),
            'channel_name' => fake()->company(),
            'category' => fake()->randomElement(['Web Development', 'Data Science', 'Machine Learning', 'DevOps']),
        ];
    }
}
