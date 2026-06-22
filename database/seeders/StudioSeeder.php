<?php

namespace Database\Seeders;

use App\Models\Studio;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $studios = [
            // Networks
            ['name' => 'Cartoon Network'],
            ['name' => 'Adult Swim'],
            ['name' => 'Nickelodeon'],
            ['name' => 'Disney Channel'],
            ['name' => 'Disney XD'],
            ['name' => 'HBO Max'],
            ['name' => 'Comedy Central'],
            ['name' => 'CBBC'],

            // Streaming
            ['name' => 'Netflix'],
            ['name' => 'Hulu'],
            ['name' => 'Amazon Prime'],
            ['name' => 'Apple TV+'],
            ['name' => 'Disney+'],

            // Studios
            ['name' => 'Frederator'],
            ['name' => 'DreamWorks Animation'],
            ['name' => 'Pixar'],
            ['name' => 'Warner Bros. Animation'],
            ['name' => 'Marvel Animation'],
            ['name' => 'Sony Pictures Animation'],
            ['name' => 'Illumination'],
            ['name' => 'Titmouse'],
            ['name' => 'Nelvana'],
            ['name' => 'Cartoon Saloon'],
            ['name' => 'Blue Sky Studios'],
            ['name' => 'Studio Ghibli'],
        ];
        foreach ($studios as $studio) {
            Studio::create($studio);
        }
    }
}
