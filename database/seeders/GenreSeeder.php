<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $genres = [
            ['name_en' => 'Adventure',        'name_ar' => 'مغامرة'],
            ['name_en' => 'Comedy',           'name_ar' => 'كوميديا'],
            ['name_en' => 'Fantasy',          'name_ar' => 'خيال'],
            ['name_en' => 'Science Fiction',  'name_ar' => 'خيال علمي'],
            ['name_en' => 'Action',           'name_ar' => 'أكشن'],
            ['name_en' => 'Drama',            'name_ar' => 'دراما'],
            ['name_en' => 'Mystery',          'name_ar' => 'غموض'],
            ['name_en' => 'Horror',           'name_ar' => 'رعب'],
            ['name_en' => 'Superhero',        'name_ar' => 'أبطال خارقون'],
            ['name_en' => 'Magical Girl',     'name_ar' => 'فتاة سحرية'],
            ['name_en' => 'Martial Arts',     'name_ar' => 'فنون قتالية'],
            ['name_en' => 'Satire',           'name_ar' => 'سخرية'],
            ['name_en' => 'Psychological',    'name_ar' => 'نفسي'],
            ['name_en' => 'Coming of Age',    'name_ar' => 'نشأة'],
            ['name_en' => 'Supernatural',     'name_ar' => 'خارق للطبيعة'],
            ['name_en' => 'Post-Apocalyptic', 'name_ar' => 'ما بعد الكارثة'],
            ['name_en' => 'Slice of Life',    'name_ar' => 'شريحة من الحياة'],
            ['name_en' => 'Musical',          'name_ar' => 'موسيقي'],
            ['name_en' => 'Mythology',        'name_ar' => 'أساطير'],
            ['name_en' => 'Mecha',            'name_ar' => 'ميكا'],
        ];

        DB::table('genres')->insert($genres);
    }
}
