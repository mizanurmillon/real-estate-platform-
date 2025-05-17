<?php

namespace Database\Seeders;

use App\Models\CMS;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class HomeChooseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CMS::insert([
             [
                "page_name"=>"home",
                "section_name"=>"home_choose",
                "title" => "Why Choose Us",
                "description"=>"We’re not just another real estate agency — we’re your trusted partner in finding the perfect place to call home. Here's why clients choose us again and again: 1. 100% Verified Listings We ensure every property listed on our site is verified and up-to-date — no surprises, no scams, just real homes you can trust. 2. Expert Local Agents Our experienced agents know the ins and outs of your target neighborhood, ensuring you get personalized, professional guidance every step of the way. 3. Fast & Transparent Process We value your time. Our smooth, step-by-step buying and renting process keeps everything simple, clear, and quick — no hidden fees or delays.4. Smart Tech + Human Touch From AI-powered chat support to mobile-optimized browsing, we blend cutting-edge tech with warm, real human support to give you the best experience.",
                "section_image1"=>"uploads/home/choose/c1c03b19f09c5744f2f513d0e21d9149b9034da7.jpg",
                "section_image2"=>"uploads/home/choose/03ec94a80cebb5d29c07be54489e13a2f9956a41.jpg",
                "section_image3"=>"uploads/home/choose/102db8816dd1f8dc00e5ee1d97693b9338abf59f.jpg",
                "section_image4"=>"uploads/home/choose/221089836a95352114e802c2e6bcbb49f8f1993d.jpg",
                "button_text"=>"Button Text",
                "button_link" => "Button Link",
            ],
            [
                "page_name"=>"more_gives",
                "section_name"=>"more_gives_purpose",
                "title" => "Our Purpose",
                "description"=>"MORE Gives was created with a single vision: To be a force for good in every community we touch. We support causes that align with our values — compassion, integrity, inclusion, and empowerment. Our areas of impact include: Housing Stability – Working with partners to ensure every family has a place to call home. Children & Education – Helping kids thrive with school supplies, mentorship, and support. Hunger Relief – Fighting food insecurity through drives and donations. Neighborhood Wellness – From community gardens to public clean-ups, we make spaces healthier. Emergency Response – Supporting families during times of crisis or natural disaster.",
                "section_image1"=>"uploads/more_gives/purpose/1d9f172bfdc1136d12b282e9fb036adab9620bf9.jpg",
                "section_image2"=>"uploads/more_gives/purpose/47c871ba2cebb3ac676fa245f8567686380bec44.jpg",
                "section_image3"=>"uploads/more_gives/purpose/97e762e019a3a76211cc6b2be87c6422f75987c3.jpg",
                "section_image4"=>"uploads/more_gives/purpose/525ec98ad6fd580ce54149a9b744aae6cfc4adbd.jpg",
                "button_text"=>null,
                "button_link" => null
            ]
        ]);
    }
}
