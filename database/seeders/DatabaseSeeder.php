<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $media = [
            [
                'title' => 'Frieren: Beyond Journey\'s End',
                'type' => 'anime',
                'genre' => 'Fantasy',
                'year' => 2023,
                'rating' => 9.3,
                'episodes' => 28,
                'studio' => 'Madhouse',
            ],
            [
                'title' => 'Vagabond',
                'type' => 'manga',
                'genre' => 'Action',
                'year' => 1998,
                'rating' => 9.2,
                'chapters' => 327,
                'author' => 'Takehiko Inoue',
            ],
            [
                'title' => 'Goblin',
                'type' => 'drama',
                'genre' => 'Romance',
                'year' => 2016,
                'rating' => 8.6,
                'episodes' => 16,
                'country' => 'Korea Selatan',
            ],
        ];

        foreach ($media as $attributes) {
            Media::updateOrCreate(
                ['title' => $attributes['title']],
                $attributes,
            );
        }

        $user = User::firstOrCreate(
            ['email' => 'dru@example.test'],
            [
                'name' => 'Dru',
                'password' => 'password',
            ],
        );

        $user->media()->syncWithoutDetaching(
            Media::query()->whereIn('title', ['Frieren: Beyond Journey\'s End', 'Vagabond'])->pluck('id'),
        );
    }
}
