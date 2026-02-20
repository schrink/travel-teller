<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ActivityTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $activityTypes = [
            ['name' => 'Sightseeing', 'description' => 'Visiting popular and historical sites in the area.'],
            ['name' => 'Trekking', 'description' => 'Engaging in long walks, typically on trails in the countryside.'],
            ['name' => 'Dining', 'description' => 'Eating out at local restaurants or cafes.'],
            ['name' => 'Shopping', 'description' => 'Visiting local markets, shops, and malls.'],
            ['name' => 'Museum Visit', 'description' => 'Exploring local museums and exhibitions.'],
            ['name' => 'Cultural Event', 'description' => 'Attending local cultural events, performances, or festivals.'],
            ['name' => 'Water Activity', 'description' => 'Engaging in water-based activities like swimming, boating, or diving.'],
            ['name' => 'Adventure Sport', 'description' => 'Participating in adrenaline-pumping activities like zip-lining, bungee jumping, etc.'],
            ['name' => 'Wildlife Safari', 'description' => 'Exploring wildlife and natural habitats, often in protected areas.'],
            ['name' => 'Relaxation', 'description' => 'Activities focused on relaxation, like spa visits, massages, etc.'],
            ['name' => 'Photography', 'description' => 'Capturing moments, landscapes, and attractions.'],
            ['name' => 'Nightlife', 'description' => 'Exploring the local nightlife, bars, clubs, and entertainment venues.']
        ];

        DB::table('activity_types')->insert($activityTypes);
    }
}
