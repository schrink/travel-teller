<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GeonamesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Path to the cities1000.txt file
        $path = storage_path('app/cities1000.txt');

        // Read the file line by line
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lines as $line) {
            // Split the line by tab to get the columns
            $columns = explode("\t", $line);

            // Insert the data into the geonames table
            DB::table('geonames')->insert([
                'geonameid' => $columns[0],
                'name' => $columns[1],
                'asciiname' => $columns[2],
                'alternatenames' => $columns[3],
                'latitude' => $columns[4],
                'longitude' => $columns[5],
                'feature_class' => $columns[6],
                'feature_code' => $columns[7],
                'country_code' => $columns[8],
                'cc2' => !empty($columns[9]) ? $columns[9] : null,
                'admin1_code' => !empty($columns[10]) ? $columns[10] : null,
                'admin2_code' => !empty($columns[11]) ? $columns[11] : null,
                'admin3_code' => !empty($columns[12]) ? $columns[12] : null,
                'admin4_code' => !empty($columns[13]) ? $columns[13] : null,
                'population' => $columns[14],
                'elevation' => !empty($columns[15]) ? $columns[15] : null,
                'dem' => $columns[16],
                'timezone' => $columns[17],
                'modification_date' => $columns[18],
            ]);

        }
    }
}
