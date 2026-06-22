<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShowGenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Genre IDs (by insertion order in GenreSeeder)
        // 1  Adventure       2  Comedy          3  Fantasy
        // 4  Science Fiction 5  Action          6  Drama
        // 7  Mystery         8  Horror          9  Superhero
        // 10 Magical Girl    11 Martial Arts    12 Satire
        // 13 Psychological   14 Coming of Age   15 Supernatural
        // 16 Post-Apocalyptic 17 Slice of Life  18 Musical
        // 19 Mythology       20 Mecha

        $showGenres = [
            // Adventure Time (1)
            ['show_id' => 1,  'genre_id' => 1],
            ['show_id' => 1,  'genre_id' => 2],
            ['show_id' => 1,  'genre_id' => 3],
            ['show_id' => 1,  'genre_id' => 14],
            ['show_id' => 1,  'genre_id' => 15],
            ['show_id' => 1,  'genre_id' => 16],

            // Regular Show (2)
            ['show_id' => 2,  'genre_id' => 2],
            ['show_id' => 2,  'genre_id' => 3],
            ['show_id' => 2,  'genre_id' => 15],
            ['show_id' => 2,  'genre_id' => 17],

            // Gravity Falls (3)
            ['show_id' => 3,  'genre_id' => 1],
            ['show_id' => 3,  'genre_id' => 2],
            ['show_id' => 3,  'genre_id' => 3],
            ['show_id' => 3,  'genre_id' => 7],
            ['show_id' => 3,  'genre_id' => 14],
            ['show_id' => 3,  'genre_id' => 15],

            // Over the Garden Wall (4)
            ['show_id' => 4,  'genre_id' => 1],
            ['show_id' => 4,  'genre_id' => 3],
            ['show_id' => 4,  'genre_id' => 7],
            ['show_id' => 4,  'genre_id' => 8],

            // Samurai Jack (5)
            ['show_id' => 5,  'genre_id' => 1],
            ['show_id' => 5,  'genre_id' => 4],
            ['show_id' => 5,  'genre_id' => 5],
            ['show_id' => 5,  'genre_id' => 11],

            // Miraculous (6)
            ['show_id' => 6,  'genre_id' => 3],
            ['show_id' => 6,  'genre_id' => 5],
            ['show_id' => 6,  'genre_id' => 9],
            ['show_id' => 6,  'genre_id' => 10],
            ['show_id' => 6,  'genre_id' => 14],

            // Steven Universe (7)
            ['show_id' => 7,  'genre_id' => 1],
            ['show_id' => 7,  'genre_id' => 3],
            ['show_id' => 7,  'genre_id' => 5],
            ['show_id' => 7,  'genre_id' => 6],
            ['show_id' => 7,  'genre_id' => 14],
            ['show_id' => 7,  'genre_id' => 18],

            // Rick and Morty (8)
            ['show_id' => 8,  'genre_id' => 1],
            ['show_id' => 8,  'genre_id' => 2],
            ['show_id' => 8,  'genre_id' => 4],
            ['show_id' => 8,  'genre_id' => 12],

            // Avatar: The Last Airbender (9)
            ['show_id' => 9,  'genre_id' => 1],
            ['show_id' => 9,  'genre_id' => 3],
            ['show_id' => 9,  'genre_id' => 5],
            ['show_id' => 9,  'genre_id' => 6],
            ['show_id' => 9,  'genre_id' => 11],
            ['show_id' => 9,  'genre_id' => 19],

            // The Legend of Korra (10)
            ['show_id' => 10, 'genre_id' => 1],
            ['show_id' => 10, 'genre_id' => 3],
            ['show_id' => 10, 'genre_id' => 5],
            ['show_id' => 10, 'genre_id' => 6],
            ['show_id' => 10, 'genre_id' => 11],

            // Star vs. the Forces of Evil (11)
            ['show_id' => 11, 'genre_id' => 1],
            ['show_id' => 11, 'genre_id' => 2],
            ['show_id' => 11, 'genre_id' => 3],
            ['show_id' => 11, 'genre_id' => 5],
            ['show_id' => 11, 'genre_id' => 10],

            // Bojack Horseman (12)
            ['show_id' => 12, 'genre_id' => 2],
            ['show_id' => 12, 'genre_id' => 6],
            ['show_id' => 12, 'genre_id' => 12],
            ['show_id' => 12, 'genre_id' => 13],

            // The Owl House (13)
            ['show_id' => 13, 'genre_id' => 1],
            ['show_id' => 13, 'genre_id' => 3],
            ['show_id' => 13, 'genre_id' => 5],
            ['show_id' => 13, 'genre_id' => 14],
            ['show_id' => 13, 'genre_id' => 15],

            // Amphibia (14)
            ['show_id' => 14, 'genre_id' => 1],
            ['show_id' => 14, 'genre_id' => 2],
            ['show_id' => 14, 'genre_id' => 3],
            ['show_id' => 14, 'genre_id' => 14],

            // The Dragon Prince (15)
            ['show_id' => 15, 'genre_id' => 1],
            ['show_id' => 15, 'genre_id' => 3],
            ['show_id' => 15, 'genre_id' => 5],
            ['show_id' => 15, 'genre_id' => 6],
            ['show_id' => 15, 'genre_id' => 19],

            // Voltron: Legendary Defender (16)
            ['show_id' => 16, 'genre_id' => 1],
            ['show_id' => 16, 'genre_id' => 4],
            ['show_id' => 16, 'genre_id' => 5],
            ['show_id' => 16, 'genre_id' => 6],
            ['show_id' => 16, 'genre_id' => 20],

            // She-Ra and the Princesses of Power (17)
            ['show_id' => 17, 'genre_id' => 1],
            ['show_id' => 17, 'genre_id' => 3],
            ['show_id' => 17, 'genre_id' => 5],
            ['show_id' => 17, 'genre_id' => 6],
            ['show_id' => 17, 'genre_id' => 14],

            // Trollhunters (18)
            ['show_id' => 18, 'genre_id' => 1],
            ['show_id' => 18, 'genre_id' => 3],
            ['show_id' => 18, 'genre_id' => 5],
            ['show_id' => 18, 'genre_id' => 14],
            ['show_id' => 18, 'genre_id' => 15],

            // Hilda (19)
            ['show_id' => 19, 'genre_id' => 1],
            ['show_id' => 19, 'genre_id' => 2],
            ['show_id' => 19, 'genre_id' => 3],
            ['show_id' => 19, 'genre_id' => 14],
            ['show_id' => 19, 'genre_id' => 15],

            // Invincible (20)
            ['show_id' => 20, 'genre_id' => 5],
            ['show_id' => 20, 'genre_id' => 6],
            ['show_id' => 20, 'genre_id' => 9],
            ['show_id' => 20, 'genre_id' => 14],

            // Phineas and Ferb (21)
            ['show_id' => 21, 'genre_id' => 1],
            ['show_id' => 21, 'genre_id' => 2],
            ['show_id' => 21, 'genre_id' => 4],
            ['show_id' => 21, 'genre_id' => 18],

            // Kim Possible (22)
            ['show_id' => 22, 'genre_id' => 1],
            ['show_id' => 22, 'genre_id' => 2],
            ['show_id' => 22, 'genre_id' => 5],
            ['show_id' => 22, 'genre_id' => 14],

            // Danny Phantom (23)
            ['show_id' => 23, 'genre_id' => 1],
            ['show_id' => 23, 'genre_id' => 2],
            ['show_id' => 23, 'genre_id' => 5],
            ['show_id' => 23, 'genre_id' => 9],
            ['show_id' => 23, 'genre_id' => 14],
            ['show_id' => 23, 'genre_id' => 15],

            // SpongeBob SquarePants (24)
            ['show_id' => 24, 'genre_id' => 1],
            ['show_id' => 24, 'genre_id' => 2],
            ['show_id' => 24, 'genre_id' => 17],

            // Ed, Edd n Eddy (25)
            ['show_id' => 25, 'genre_id' => 2],
            ['show_id' => 25, 'genre_id' => 17],

            // Johnny Bravo (26)
            ['show_id' => 26, 'genre_id' => 2],
            ['show_id' => 26, 'genre_id' => 17],

            // The Loud House (27)
            ['show_id' => 27, 'genre_id' => 2],
            ['show_id' => 27, 'genre_id' => 14],
            ['show_id' => 27, 'genre_id' => 17],

            // Young Justice (28)
            ['show_id' => 28, 'genre_id' => 1],
            ['show_id' => 28, 'genre_id' => 5],
            ['show_id' => 28, 'genre_id' => 6],
            ['show_id' => 28, 'genre_id' => 9],
            ['show_id' => 28, 'genre_id' => 14],
        ];

        DB::table('show_genres')->insert($showGenres);
    }
}
