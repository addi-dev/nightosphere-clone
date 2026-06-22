<?php

namespace Database\Seeders;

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
        $this->call([
            StudioSeeder::class,
            GenreSeeder::class,
            ShowSeeder::class,
            ShowGenreSeeder::class,
            SeasonSeeder::class,
            EpisodeSeeder::class,
            AuthorSeeder::class,
            ShowAuthorSeeder::class,
        ]);
    }
}
