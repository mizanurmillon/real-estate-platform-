<?php

namespace Database\Seeders;

use App\Models\CMS;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UnitedRealStateLeaderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CMS::insert([
            [
                "page_name"=>"united_real_state",
                "section_name"=>"united_real_state_leader",
                "title"=>"John Wick",
                "sub_title"=>"Managing Broker, MORE Realty",
                "description"=>"We’re proud to align with a company that shares our values of innovation, independence, and integrity. United gives us the scale to compete nationally, while letting us lead with our local heart.",
                "image_url"=>"backend/images/6665400c7699b824fd57fb4630140a746a328d48.jpg",
            ]
            ]);
    }
}
