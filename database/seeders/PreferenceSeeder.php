<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PreferenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $preferences = [
            ['name' => 'Historical Sites', 'description' => 'Preference for visiting historical sites and monuments.'],
            ['name' => 'Nature & Parks', 'description' => 'Preference for natural parks, forests, and scenic beauty.'],
            ['name' => 'Museums', 'description' => 'Preference for visiting museums and exhibitions.'],
            ['name' => 'Shopping', 'description' => 'Preference for shopping areas, markets, and malls.'],
            ['name' => 'Local Cuisine', 'description' => 'Preference for trying out local dishes and cuisines.'],
            ['name' => 'Adventure Activities', 'description' => 'Preference for adventurous activities like hiking, trekking, etc.'],
            ['name' => 'Nightlife & Entertainment', 'description' => 'Preference for nightlife, bars, clubs, and entertainment.'],
            ['name' => 'Cultural Events', 'description' => 'Preference for attending cultural events, festivals, and local traditions.'],
            ['name' => 'Relaxation & Spa', 'description' => 'Preference for relaxation, spas, and wellness centers.'],
            ['name' => 'Water Activities', 'description' => 'Preference for activities like swimming, diving, boating, etc.'],
            ['name' => 'Wildlife & Safari', 'description' => 'Preference for wildlife safaris, zoos, and animal encounters.'],
            ['name' => 'Photography', 'description' => 'Preference for scenic spots and locations ideal for photography.'],
            ['name' => 'Family Friendly', 'description' => 'Preference for places and activities suitable for family and kids.'],
            ['name' => 'Pet Friendly', 'description' => 'Preference for places and activities suitable for pets.'],
            ['name' => 'Solo Travel', 'description' => 'Preference for activities and places suitable for solo travelers.'],
            ['name' => 'Dating', 'description' => 'Preference for activities and places with dating opportunities.'],
            ['name' => 'Group Tours', 'description' => 'Preference for group tours and guided activities.'],
            ['name' => 'Budget Travel', 'description' => 'Preference for budget-friendly places and activities.'],
            ['name' => 'Luxury Travel', 'description' => 'Preference for luxury places, hotels, and activities.']
        ];

        DB::table('preferences')->insert($preferences);
    }
}
