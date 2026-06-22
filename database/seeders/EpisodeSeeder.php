<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EpisodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $episodes = [
            // Season 1
            ['season_id' => 1, 'episode_number' => 1, 'title_ar' => 'الحلقة 01', 'thumbnail_url' => 'GF-101jpg', 'created_at' => $now, 'updated_at' => $now],
            ['season_id' => 1, 'episode_number' => 2, 'title_ar' => 'الحلقة 02', 'thumbnail_url' => 'GF-102jpg', 'created_at' => $now, 'updated_at' => $now],
            ['season_id' => 1, 'episode_number' => 3, 'title_ar' => 'الحلقة 03', 'thumbnail_url' => 'GF-103jpg', 'created_at' => $now, 'updated_at' => $now],
            // Season 2
            ['season_id' => 2, 'episode_number' => 1, 'title_ar' => 'الحلقة 01', 'thumbnail_url' => 'GF-201jpg', 'created_at' => $now, 'updated_at' => $now],
            ['season_id' => 2, 'episode_number' => 2, 'title_ar' => 'الحلقة 02', 'thumbnail_url' => 'GF-202jpg', 'created_at' => $now, 'updated_at' => $now],
            ['season_id' => 2, 'episode_number' => 3, 'title_ar' => 'الحلقة 03', 'thumbnail_url' => 'GF-203jpg', 'created_at' => $now, 'updated_at' => $now],
        ];

        DB::table('episodes')->insert($episodes);
    }
}
