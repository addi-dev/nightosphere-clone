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
            ['name_en' => 'Cartoon Network', 'name_ar' => 'كارتون نتورك'],
            ['name_en' => 'Adult Swim', 'name_ar' => 'أدلت سويم'],
            ['name_en' => 'Nickelodeon', 'name_ar' => 'نيكلوديون'],
            ['name_en' => 'Disney Channel', 'name_ar' => 'قناة ديزني'],
            ['name_en' => 'Disney XD', 'name_ar' => 'ديزني إكس دي'],
            ['name_en' => 'HBO Max', 'name_ar' => 'إتش بي أو ماكس'],
            ['name_en' => 'Comedy Central', 'name_ar' => 'كوميدي سنترال'],
            ['name_en' => 'CBBC', 'name_ar' => 'سي بي بي سي'],

            // Streaming
            ['name_en' => 'Netflix', 'name_ar' => 'نتفليكس'],
            ['name_en' => 'Hulu', 'name_ar' => 'هولو'],
            ['name_en' => 'Amazon Prime', 'name_ar' => 'أمازون برايم'],
            ['name_en' => 'Apple TV+', 'name_ar' => 'آبل تي في بلاس'],
            ['name_en' => 'Disney+', 'name_ar' => 'ديزني بلاس'],

            // Studios
            ['name_en' => 'Frederator', 'name_ar' => 'فريديراتور'],
            ['name_en' => 'DreamWorks Animation', 'name_ar' => 'دريم ووركس أنيميشن'],
            ['name_en' => 'Pixar', 'name_ar' => 'بيكسار'],
            ['name_en' => 'Warner Bros. Animation', 'name_ar' => 'وارنر براذرز أنيميشن'],
            ['name_en' => 'Marvel Animation', 'name_ar' => 'مارفل أنيميشن'],
            ['name_en' => 'Sony Pictures Animation', 'name_ar' => 'سوني بيكتشرز أنيميشن'],
            ['name_en' => 'Illumination', 'name_ar' => 'إليومينيشن'],
            ['name_en' => 'Titmouse', 'name_ar' => 'تيتماوس'],
            ['name_en' => 'Nelvana', 'name_ar' => 'نلفانا'],
            ['name_en' => 'Cartoon Saloon', 'name_ar' => 'كارتون سالون'],
            ['name_en' => 'Blue Sky Studios', 'name_ar' => 'بلو سكاي ستوديوز'],
            ['name_en' => 'Studio Ghibli', 'name_ar' => 'ستوديو جيبلي'],
        ];
        foreach ($studios as $studio) {
            Studio::create($studio);
        }
    }
}
