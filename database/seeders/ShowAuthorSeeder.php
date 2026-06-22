<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShowAuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $showAuthors = [
            // Adventure Time
            ['show_id' => 1,  'author_id' => 1],   // Pendleton Ward

            // Regular Show
            ['show_id' => 2,  'author_id' => 2],   // J.G. Quintel

            // Gravity Falls
            ['show_id' => 3,  'author_id' => 3],   // Alex Hirsch

            // Over the Garden Wall
            ['show_id' => 4,  'author_id' => 4],   // Patrick McHale

            // Samurai Jack
            ['show_id' => 5,  'author_id' => 5],   // Genndy Tartakovsky

            // Miraculous
            ['show_id' => 6,  'author_id' => 6],   // Thomas Astruc

            // Steven Universe
            ['show_id' => 7,  'author_id' => 7],   // Rebecca Sugar

            // Rick and Morty — only Dan Harmon is in your seeder, Justin Roiland is not
            ['show_id' => 8,  'author_id' => 8],   // Dan Harmon

            // Avatar: The Last Airbender — only DiMartino is in your seeder, Konietzko is not
            ['show_id' => 9,  'author_id' => 9],   // Michael DiMartino

            // The Legend of Korra — same
            ['show_id' => 10, 'author_id' => 9],   // Michael DiMartino

            // Star vs. the Forces of Evil
            ['show_id' => 11, 'author_id' => 10],  // Daron Nefcy

            // Bojack Horseman
            ['show_id' => 12, 'author_id' => 11],  // Raphael Bob-Waksberg

            // The Owl House
            ['show_id' => 13, 'author_id' => 12],  // Dana Terrace

            // Amphibia
            ['show_id' => 14, 'author_id' => 13],  // Matt Braly

            // The Dragon Prince
            ['show_id' => 15, 'author_id' => 14],  // Aaron Ehasz

            // Voltron: Legendary Defender
            ['show_id' => 16, 'author_id' => 15],  // Joaquim Dos Santos

            // She-Ra and the Princesses of Power
            ['show_id' => 17, 'author_id' => 16],  // Noelle Stevenson

            // Trollhunters
            ['show_id' => 18, 'author_id' => 17],  // Guillermo del Toro

            // Hilda
            ['show_id' => 19, 'author_id' => 18],  // Luke Pearson

            // Invincible
            ['show_id' => 20, 'author_id' => 19],  // Robert Kirkman

            // Phineas and Ferb — only Povenmire is in your seeder, Jeff Marsh is not
            ['show_id' => 21, 'author_id' => 20],  // Dan Povenmire

            // Kim Possible — only McCorkle is in your seeder, Bob Schooley is not
            ['show_id' => 22, 'author_id' => 21],  // Mark McCorkle

            // Danny Phantom
            ['show_id' => 23, 'author_id' => 22],  // Butch Hartman

            // SpongeBob SquarePants
            ['show_id' => 24, 'author_id' => 23],  // Stephen Hillenburg

            // Ed, Edd n Eddy
            ['show_id' => 25, 'author_id' => 24],  // Danny Antonucci

            // Johnny Bravo (show_id 26)  — Van Partible not in seeder, skipped
            // The Loud House (show_id 27) — Chris Savino not in seeder, skipped
            // Young Justice (show_id 28) — Greg Weisman not in seeder, skipped
        ];
        DB::table('show_authors')->insert($showAuthors);
    }
}
