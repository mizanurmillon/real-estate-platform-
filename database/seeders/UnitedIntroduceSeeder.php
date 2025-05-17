<?php

namespace Database\Seeders;

use App\Models\CMS;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UnitedIntroduceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CMS::insert([
            [
                'page_name'=>"united_real_state",
                "section_name"=>"united_real_state_introduce",
                "title"=>"Introduction: A Partnership That Elevates Us All",
                "description"=>"At MORE Realty, we're proud to be a part of the United Real Estate network — a forward-thinking organization that’s transforming the real estate industry nationwide. United Real Estate empowers independent brokerages like ours with cutting-edge technology, expansive resources, and a national network — all while allowing us to preserve the values and culture that define our local identity.
                Together, we bring a seamless experience to clients and a powerful platform for agents to thrive.",
                "image_url"=>null
            ],
            [
                'page_name'=>"united_real_state",
                "section_name"=>"united_real_state_introduces",
                "title"=>"Who Is United Real Estate?",
                "description"=>"United Real Estate is one of the fastest-growing real estate companies in the country, serving over 18,000 agents across 100+ offices. The company is committed to reshaping the future of real estate through:
                ✅ A modern, agent-centric business model
                ✅ Comprehensive training & education programs
                ✅ Cloud-based productivity platforms
                ✅ National marketing exposure
                ✅ Powerful data and analytics tools
                United’s mission is clear: to support agents with freedom, flexibility, and the tools they need to succeed in any market.",
                "image_url"=>"backend/imges/8054f9a0cf8d7dd31414d5646af94f3b8addc54b.jpg"
            ],
            [
                'page_name'=>"united_real_state",
                "section_name"=>"united_real_state_introduces",
                "title"=>"Who Is United Real Estate?",
                "description"=>"United Real Estate is one of the fastest-growing real estate companies in the country, serving over 18,000 agents across 100+ offices. The company is committed to reshaping the future of real estate through:
                ✅ A modern, agent-centric business model
                ✅ Comprehensive training & education programs
                ✅ Cloud-based productivity platforms
                ✅ National marketing exposure
                ✅ Powerful data and analytics tools
                United’s mission is clear: to support agents with freedom, flexibility, and the tools they need to succeed in any market.",
                "image_url"=>"backend/imges/8054f9a0cf8d7dd31414d5646af94f3b8addc54b.jpg"
            ],
            [
                'page_name'=>"united_real_state",
                "section_name"=>"united_real_state_introduces",
                "title"=>"Who Is United Real Estate?",
                "description"=>"United Real Estate is one of the fastest-growing real estate companies in the country, serving over 18,000 agents across 100+ offices. The company is committed to reshaping the future of real estate through:
                ✅ A modern, agent-centric business model
                ✅ Comprehensive training & education programs
                ✅ Cloud-based productivity platforms
                ✅ National marketing exposure
                ✅ Powerful data and analytics tools
                United’s mission is clear: to support agents with freedom, flexibility, and the tools they need to succeed in any market.",
                "image_url"=>"backend/imges/8054f9a0cf8d7dd31414d5646af94f3b8addc54b.jpg"
            ],
        ]);
    }
}
