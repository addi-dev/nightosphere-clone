<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $authors = [
            ['name_en' => 'Pendleton Ward',        'name_ar' => 'بيندلتون وارد'],        // Adventure Time
            ['name_en' => 'J.G. Quintel',           'name_ar' => 'جيه جي كوينتل'],        // Regular Show
            ['name_en' => 'Alex Hirsch',            'name_ar' => 'أليكس هيرش'],            // Gravity Falls
            ['name_en' => 'Patrick McHale',         'name_ar' => 'باتريك ماكهيل'],         // Over the Garden Wall
            ['name_en' => 'Genndy Tartakovsky',     'name_ar' => 'جيندي تارتاكوفسكي'],    // Samurai Jack
            ['name_en' => 'Thomas Astruc',          'name_ar' => 'توماس أستروك'],          // Miraculous
            ['name_en' => 'Rebecca Sugar',          'name_ar' => 'ريبيكا شوغر'],          // Steven Universe
            ['name_en' => 'Dan Harmon',             'name_ar' => 'دان هارمون'],            // Rick and Morty
            ['name_en' => 'Michael DiMartino',      'name_ar' => 'مايكل ديمارتينو'],      // Avatar + Korra
            ['name_en' => 'Daron Nefcy',            'name_ar' => 'دارون نيفسي'],           // Star vs. the Forces of Evil
            ['name_en' => 'Raphael Bob-Waksberg',   'name_ar' => 'رافاييل بوب-واكسبرغ'],  // Bojack Horseman
            ['name_en' => 'Dana Terrace',           'name_ar' => 'دانا تيراس'],            // The Owl House
            ['name_en' => 'Matt Braly',             'name_ar' => 'مات برالي'],             // Amphibia
            ['name_en' => 'Aaron Ehasz',            'name_ar' => 'آرون إيهاز'],            // The Dragon Prince
            ['name_en' => 'Joaquim Dos Santos',     'name_ar' => 'خواكيم دوس سانتوس'],    // Voltron
            ['name_en' => 'Noelle Stevenson',       'name_ar' => 'نويل ستيفنسون'],        // She-Ra
            ['name_en' => 'Guillermo del Toro',     'name_ar' => 'غييرمو ديل تورو'],      // Trollhunters
            ['name_en' => 'Luke Pearson',           'name_ar' => 'لوك بيرسون'],            // Hilda
            ['name_en' => 'Robert Kirkman',         'name_ar' => 'روبرت كيركمان'],         // Invincible
            ['name_en' => 'Dan Povenmire',          'name_ar' => 'دان بوفنماير'],          // Phineas and Ferb
            ['name_en' => 'Mark McCorkle',          'name_ar' => 'مارك ماكوركل'],          // Kim Possible
            ['name_en' => 'Butch Hartman',          'name_ar' => 'بوتش هارتمان'],          // Danny Phantom
            ['name_en' => 'Stephen Hillenburg',     'name_ar' => 'ستيفن هيلينبرغ'],       // SpongeBob
            ['name_en' => 'Danny Antonucci',        'name_ar' => 'داني أنتونوتشي'],        // Ed, Edd n Eddy
        ];
        DB::table('authors')->insert($authors);
    }
}
