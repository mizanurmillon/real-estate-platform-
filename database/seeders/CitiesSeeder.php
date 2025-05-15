<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('cities')->insert([
            [
                'country_id' => 1,
                'city_name' => 'Portland',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'country_id' => 1,
                'city_name' => 'Eugene',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'country_id' => 1,
                'city_name' => 'Central Oregon',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'country_id' => 1,
                'city_name' => 'Salem',
                'status' => 'inactive',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'country_id' => 1,
                'city_name' => 'Vancouver',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'country_id' => 2,
                'city_name' => 'Kirkland',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'country_id' => 3,
                'city_name' => 'Eugene',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'country_id' => 3,
                'city_name' => 'Albuquerque',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'country_id' => 4,
                'city_name' => 'Las Vegas',
                'status' => 'inactive',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'country_id' => 5,
                'city_name' => 'Southern Idaho',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'country_id' => 5,
                'city_name' => 'Northern Idaho',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
