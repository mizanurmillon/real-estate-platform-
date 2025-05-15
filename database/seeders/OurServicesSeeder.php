<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class OurServicesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('our_services')->insert([
            [
                'title' => 'Buying & Selling Commercial Properties',
                'description' => 'We help clients purchase and sell commercial spaces with confidence—handling pricing, marketing, negotiations, and closing.',
                'icon' => 'backend/images/Frame (1).svg',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Leasing & Tenant Representation',
                'description' => 'From securing tenants to negotiating lease terms, we represent both landlords and tenants to ensure mutually beneficial outcomes.',
                'icon' => 'backend/images/Frame (2).svg',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Investment Strategy & Advisory',
                'description' => 'We guide investors through smart commercial opportunities, offering ROI analysis, risk assessments, and portfolio planning.',
                'icon' => 'backend/images/Frame (3).svg',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Market Analysis & Property Valuation',
                'description' => 'Get data-driven insights with accurate property valuations, local trend analysis, and competitive benchmarking.',
                'icon' => 'backend/images/Frame (4).svg',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Site Selection & Location Research',
                'description' => 'We help you find the right space by analyzing location dynamics, foot traffic, zoning, and target market alignment.',
                'icon' => 'backend/images/Frame (5).svg',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
