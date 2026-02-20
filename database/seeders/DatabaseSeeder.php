<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();

        $user = \App\Models\User::factory()->create([
            'name' => 'Admin',
            'email' => 'test@example.com',
            'role' => 'admin',
        ]);

        $user->tokens()->create([
            'name' => 'api-token',
            'token' => '530c88fddfe6b4f263a386d990e8f88194bbad22b52e55c4a1a170d63fc9a143',
            'abilities' => ['*'],
        ]);


        $this->call(NarrationStyleSeeder::class);
        $this->call(PreferenceSeeder::class);
        $this->call(ActivityTypesSeeder::class);
        $this->call(GeonamesTableSeeder::class);
    }
}
