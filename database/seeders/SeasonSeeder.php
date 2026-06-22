<?php

namespace Database\Seeders;

use App\Models\Season;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SeasonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $seasons = [
            // Adventure Time (10 seasons)
            ['show_id' => 1, 'season_number' => 1],
            ['show_id' => 1, 'season_number' => 2],
            ['show_id' => 1, 'season_number' => 3],
            ['show_id' => 1, 'season_number' => 4],
            ['show_id' => 1, 'season_number' => 5],
            ['show_id' => 1, 'season_number' => 6],
            ['show_id' => 1, 'season_number' => 7],
            ['show_id' => 1, 'season_number' => 8],
            ['show_id' => 1, 'season_number' => 9],
            ['show_id' => 1, 'season_number' => 10],

            // Regular Show (8 seasons)
            ['show_id' => 2, 'season_number' => 1],
            ['show_id' => 2, 'season_number' => 2],
            ['show_id' => 2, 'season_number' => 3],
            ['show_id' => 2, 'season_number' => 4],
            ['show_id' => 2, 'season_number' => 5],
            ['show_id' => 2, 'season_number' => 6],
            ['show_id' => 2, 'season_number' => 7],
            ['show_id' => 2, 'season_number' => 8],

            // Gravity Falls (2 seasons)
            ['show_id' => 3, 'season_number' => 1],
            ['show_id' => 3, 'season_number' => 2],

            // Over the Garden Wall (1 season — miniseries)
            ['show_id' => 4, 'season_number' => 1],

            // Samurai Jack (5 seasons)
            ['show_id' => 5, 'season_number' => 1],
            ['show_id' => 5, 'season_number' => 2],
            ['show_id' => 5, 'season_number' => 3],
            ['show_id' => 5, 'season_number' => 4],
            ['show_id' => 5, 'season_number' => 5],

            // Miraculous: Tales of Ladybug & Cat Noir (5 seasons)
            ['show_id' => 6, 'season_number' => 1],
            ['show_id' => 6, 'season_number' => 2],
            ['show_id' => 6, 'season_number' => 3],
            ['show_id' => 6, 'season_number' => 4],
            ['show_id' => 6, 'season_number' => 5],

            // Steven Universe (5 seasons)
            ['show_id' => 7, 'season_number' => 1],
            ['show_id' => 7, 'season_number' => 2],
            ['show_id' => 7, 'season_number' => 3],
            ['show_id' => 7, 'season_number' => 4],
            ['show_id' => 7, 'season_number' => 5],

            // Rick and Morty (7 seasons)
            ['show_id' => 8, 'season_number' => 1],
            ['show_id' => 8, 'season_number' => 2],
            ['show_id' => 8, 'season_number' => 3],
            ['show_id' => 8, 'season_number' => 4],
            ['show_id' => 8, 'season_number' => 5],
            ['show_id' => 8, 'season_number' => 6],
            ['show_id' => 8, 'season_number' => 7],

            // Avatar: The Last Airbender (3 books/seasons)
            ['show_id' => 9, 'season_number' => 1],
            ['show_id' => 9, 'season_number' => 2],
            ['show_id' => 9, 'season_number' => 3],

            // The Legend of Korra (4 books/seasons)
            ['show_id' => 10, 'season_number' => 1],
            ['show_id' => 10, 'season_number' => 2],
            ['show_id' => 10, 'season_number' => 3],
            ['show_id' => 10, 'season_number' => 4],

            // Star vs. the Forces of Evil (4 seasons)
            ['show_id' => 11, 'season_number' => 1],
            ['show_id' => 11, 'season_number' => 2],
            ['show_id' => 11, 'season_number' => 3],
            ['show_id' => 11, 'season_number' => 4],

            // Bojack Horseman (6 seasons)
            ['show_id' => 12, 'season_number' => 1],
            ['show_id' => 12, 'season_number' => 2],
            ['show_id' => 12, 'season_number' => 3],
            ['show_id' => 12, 'season_number' => 4],
            ['show_id' => 12, 'season_number' => 5],
            ['show_id' => 12, 'season_number' => 6],

            // The Owl House (3 seasons)
            ['show_id' => 13, 'season_number' => 1],
            ['show_id' => 13, 'season_number' => 2],
            ['show_id' => 13, 'season_number' => 3],

            // Amphibia (3 seasons)
            ['show_id' => 14, 'season_number' => 1],
            ['show_id' => 14, 'season_number' => 2],
            ['show_id' => 14, 'season_number' => 3],

            // The Dragon Prince (5 seasons)
            ['show_id' => 15, 'season_number' => 1],
            ['show_id' => 15, 'season_number' => 2],
            ['show_id' => 15, 'season_number' => 3],
            ['show_id' => 15, 'season_number' => 4],
            ['show_id' => 15, 'season_number' => 5],

            // Voltron: Legendary Defender (8 seasons)
            ['show_id' => 16, 'season_number' => 1],
            ['show_id' => 16, 'season_number' => 2],
            ['show_id' => 16, 'season_number' => 3],
            ['show_id' => 16, 'season_number' => 4],
            ['show_id' => 16, 'season_number' => 5],
            ['show_id' => 16, 'season_number' => 6],
            ['show_id' => 16, 'season_number' => 7],
            ['show_id' => 16, 'season_number' => 8],

            // She-Ra and the Princesses of Power (5 seasons)
            ['show_id' => 17, 'season_number' => 1],
            ['show_id' => 17, 'season_number' => 2],
            ['show_id' => 17, 'season_number' => 3],
            ['show_id' => 17, 'season_number' => 4],
            ['show_id' => 17, 'season_number' => 5],

            // Trollhunters: Tales of Arcadia (3 seasons)
            ['show_id' => 18, 'season_number' => 1],
            ['show_id' => 18, 'season_number' => 2],
            ['show_id' => 18, 'season_number' => 3],

            // Hilda (3 seasons)
            ['show_id' => 19, 'season_number' => 1],
            ['show_id' => 19, 'season_number' => 2],
            ['show_id' => 19, 'season_number' => 3],

            // Invincible (3 seasons)
            ['show_id' => 20, 'season_number' => 1],
            ['show_id' => 20, 'season_number' => 2],
            ['show_id' => 20, 'season_number' => 3],

            // Phineas and Ferb (4 seasons)
            ['show_id' => 21, 'season_number' => 1],
            ['show_id' => 21, 'season_number' => 2],
            ['show_id' => 21, 'season_number' => 3],
            ['show_id' => 21, 'season_number' => 4],

            // Kim Possible (4 seasons)
            ['show_id' => 22, 'season_number' => 1],
            ['show_id' => 22, 'season_number' => 2],
            ['show_id' => 22, 'season_number' => 3],
            ['show_id' => 22, 'season_number' => 4],

            // Danny Phantom (3 seasons)
            ['show_id' => 23, 'season_number' => 1],
            ['show_id' => 23, 'season_number' => 2],
            ['show_id' => 23, 'season_number' => 3],

            // SpongeBob SquarePants (14 seasons)
            ['show_id' => 24, 'season_number' => 1],
            ['show_id' => 24, 'season_number' => 2],
            ['show_id' => 24, 'season_number' => 3],
            ['show_id' => 24, 'season_number' => 4],
            ['show_id' => 24, 'season_number' => 5],
            ['show_id' => 24, 'season_number' => 6],
            ['show_id' => 24, 'season_number' => 7],
            ['show_id' => 24, 'season_number' => 8],
            ['show_id' => 24, 'season_number' => 9],
            ['show_id' => 24, 'season_number' => 10],
            ['show_id' => 24, 'season_number' => 11],
            ['show_id' => 24, 'season_number' => 12],
            ['show_id' => 24, 'season_number' => 13],
            ['show_id' => 24, 'season_number' => 14],

            // Ed, Edd n Eddy (6 seasons)
            ['show_id' => 25, 'season_number' => 1],
            ['show_id' => 25, 'season_number' => 2],
            ['show_id' => 25, 'season_number' => 3],
            ['show_id' => 25, 'season_number' => 4],
            ['show_id' => 25, 'season_number' => 5],
            ['show_id' => 25, 'season_number' => 6],
        ];
        foreach ($seasons as $season) {
            Season::create($season);
        }
    }
}
