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
                "description"=>"<p>We’re not just another real estate agency — we’re your trusted partner in finding the perfect place to call home. Here's why clients choose us again and again:</p><p>&nbsp;</p><p><strong>1. 100% Verified Listings</strong></p><p>We ensure every property listed on our site is verified and up-to-date — no surprises, no scams, just real homes you can trust.</p><p>&nbsp;</p><p><strong>2. Expert Local Agents</strong></p><p>Our experienced agents know the ins and outs of your target neighborhood, ensuring you get personalized, professional guidance every step of the way.</p><p>&nbsp;</p><p><strong>3. Fast &amp; Transparent Process</strong></p><p>We value your time. Our smooth, step-by-step buying and renting process keeps everything simple, clear, and quick — no hidden fees or delays.</p><p>&nbsp;</p><p><strong>4. Smart Tech + Human Touch</strong></p><p>From AI-powered chat support to mobile-optimized browsing, we blend cutting-edge tech with warm, real human support to give you the best experience.</p>",
                "sub_description" => "<p>We’re not just another real estate agency — we’re your trusted partner in finding the perfect place to call home. Here's why clients choose us again and again:</p>",
                "section_image1"=>"backend/images/102db8816dd1f8dc00e5ee1d97693b9338abf59f-min.jpg",
                "section_image2"=>"backend/images/102db8816dd1f8dc00e5ee1d97693b9338abf59f-min.jpg",
                "section_image3"=>"backend/images/102db8816dd1f8dc00e5ee1d97693b9338abf59f-min.jpg",
                "section_image4"=>"backend/images/102db8816dd1f8dc00e5ee1d97693b9338abf59f-min.jpg",
                "button_text"=>"Button Text",
                "button_link" => "Button Link",
            ],
            [
                "page_name"=>"more_gives",
                "section_name"=>"more_gives_purpose",
                "title" => "Our Purpose",
                "description"=>"<p>MORE Gives was created with a single vision:&nbsp;</p><p>To be a force for good in every community we touch. We support causes that align with our values — compassion, integrity, inclusion, and empowerment.&nbsp;</p><p>Our areas of impact include:&nbsp;</p><ul><li>Housing Stability – Working with partners to ensure every family has a place to call home.&nbsp;</li><li>Children &amp; Education – Helping kids thrive with school supplies, mentorship, and support.&nbsp;</li><li>Hunger Relief – Fighting food insecurity through drives and donations.&nbsp;</li><li>Neighborhood Wellness – From community gardens to public clean-ups, we make spaces healthier.&nbsp;</li><li>Emergency Response – Supporting families during times of crisis or natural disaster.</li></ul>",
                "sub_description" => null,
                "section_image1"=>"backend/images/97e762e019a3a76211cc6b2be87c6422f75987c3-min.jpg",
                "section_image2"=>"backend/images/97e762e019a3a76211cc6b2be87c6422f75987c3-min.jpg",
                "section_image3"=>"backend/images/97e762e019a3a76211cc6b2be87c6422f75987c3-min.jpg",
                "section_image4"=>"backend/images/97e762e019a3a76211cc6b2be87c6422f75987c3-min.jpg",
                "button_text"=>null,
                "button_link" => null
            ]
        ]);
    }
}
