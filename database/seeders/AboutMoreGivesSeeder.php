<?php

namespace Database\Seeders;

use App\Models\CMS;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AboutMoreGivesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CMS::insert([
            [
                "page_name"=>"about",
                "section_name"=>"about_more_gives",
                "title"=>"MORE Gives: Committed to Community",
                "description"=>"We’re passionate about giving back. Through MORE Gives, we support local nonprofits, housing programs, and community development initiatives. Real estate is our profession—community impact is our purpose.",
                "sub_title"=>"A Proud Partner of United Real Estate",
                "sub_description"=>"As part of the United Real Estate network, MORE Realty benefits from national reach, powerful resources, and a shared commitment to excellence. This partnership allows us to bring you the best of both worlds: local dedication and national strength.",
                "image_url"=>"backend/images/2abb99e6fb36fa939a1f4c5133adab8b181603e2-min.jpg",
            ]
            ]);
    }
}
