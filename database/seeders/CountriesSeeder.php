<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CountriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('countries')->insert([
            [
                'country_name' => 'Oregon',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'country_name' => 'Washington',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'country_name' => 'New Mexico',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'country_name' => 'Nevada',
                'status' => 'inactive',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'country_name' => 'Idaho',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
