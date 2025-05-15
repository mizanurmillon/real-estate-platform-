<?php

namespace Database\Seeders;

use App\Models\CMS;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CMSSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         CMS::insert([
            [
                "page_name"=>"home",
                "section_name"=>"home_banner",
                "title" => "Homes Made for Living, Investments Made for Life",
                "description"=>"Browse thousands of properties for sale and rent, handpicked to match your lifestyle and budget.",
                "background_image"=>"uploads/home/banner/38d9378abde70f4e0da3e87eb53285a4e866d9f0.jpg"
            ],
            [
                "page_name"=>"buying",
                "section_name"=>"buying_banner",
                "title" => "Discover the Smartest Way to Buy a Home with MORE Realty by Your Side",
                "description"=>"From finding the perfect neighborhood to closing the deal, our experienced agents are here to guide you through every step of the home buying process.",
                "background_image"=>"uploads/buying/banner/38d9378abde70f4e0da3e87eb53285a4e866d9f0.jpg"
            ],
            [
                "page_name"=>"selling",
                "section_name"=>"selling_banner",
                "title" => "Partner with MORE Realty to Sell Your Home Quickly, Smoothly, and at the Right Price",
                "description"=>"Our experienced agents provide strategic pricing, expert marketing, and full-service support to ensure your home stands out and sells with success.",
                "background_image"=>"uploads/selling/banner/38d9378abde70f4e0da3e87eb53285a4e866d9f0.jpg"
            ],
            [
                "page_name"=>"commercial",
                "section_name"=>"commercial_banner",
                "title" => "Commercial Real Estate Solutions for Buyers, Sellers & Investors",
                "description"=>"Explore opportunities in office, retail, industrial, and investment properties—backed by expert guidance every step of the way.",
                "background_image"=>"uploads/commercial/banner/38d9378abde70f4e0da3e87eb53285a4e866d9f0.jpg"
            ],
            [
                "page_name"=>"contact",
                "section_name"=>"contact_banner",
                "title" => "Empowering Real Estate Dreams with Local Expertise and Trusted Relationships",
                "description"=>"At MORE Realty, we’re committed to guiding you with knowledge, integrity, and a personal touch—whether you’re buying, selling, or investing.",
                "background_image"=>"uploads/contact/banner/38d9378abde70f4e0da3e87eb53285a4e866d9f0.jpg"
            ],
            [
                "page_name"=>"join",
                "section_name"=>"join_banner",
                "title" => "Unlock Your Potential with MORE Realty",
                "description"=>"Join a brokerage that puts your growth first—with the tools, support, and culture to build a thriving real estate career on your terms.",
                "background_image"=>"uploads/join/banner/38d9378abde70f4e0da3e87eb53285a4e866d9f0.jpg"
            ],
            [
                "page_name"=>"about",
                "section_name"=>"about_banner",
                "title" => "Empowering Real Estate Dreams with Local Expertise and Trusted Relationships",
                "description"=>"At MORE Realty, we’re committed to guiding you with knowledge, integrity, and a personal touch—whether you’re buying, selling, or investing.",
                "background_image"=>"uploads/about/banner/38d9378abde70f4e0da3e87eb53285a4e866d9f0.jpg"
            ],
            [
                "page_name"=>"team",
                "section_name"=>"team_banner",
                "title" => "Meet the People Behind MORE Realty",
                "description"=>"Our team is made up of passionate, experienced professionals who are dedicated to helping you achieve your real estate goals. Get to know the faces driving our mission forward.",
                "background_image"=>"uploads/team/banner/38d9378abde70f4e0da3e87eb53285a4e866d9f0.jpg"
            ],
            [
                "page_name"=>"blog",
                "section_name"=>"blog_banner",
                "title" => "Explore the Latest Insights, News & Stories from MORE Realty",
                "description"=>"From real estate trends and expert tips to community events and inspiring success stories — discover everything happening in and around MORE Realty. Stay informed, stay inspired.",
                "background_image"=>"uploads/blog/banner/38d9378abde70f4e0da3e87eb53285a4e866d9f0.jpg"
            ],
            [
                "page_name"=>"more_gives",
                "section_name"=>"more_gives_banner",
                "title" => "Creating Real Impact for Real People, One Community at a Time",
                "description"=>"A home is more than four walls — it’s connection, care, and community. Through MORE Gives, we give back to uplift lives and strengthen the neighborhoods we serve.",
                "background_image"=>"uploads/more_gives/banner/38d9378abde70f4e0da3e87eb53285a4e866d9f0.jpg"
            ],
            [
                "page_name"=>"united_real_state",
                "section_name"=>"united_real_state_banner",
                "title" => "United Real Estate — National Reach. Local Expertise.",
                "description"=>"Through our partnership with United Real Estate, we combine national strength with local focus — delivering smarter solutions, unmatched support, and innovative tools that drive success for both clients and agents.",
                "background_image"=>"uploads/united_real_state/banner/38d9378abde70f4e0da3e87eb53285a4e866d9f0.jpg"
            ],
            [
                "page_name"=>"our_office",
                "section_name"=>"our_office_banner",
                "title" => "Our Offices — Local Presence, Regional Strength",
                "description"=>"From Oregon to New Mexico, our offices reflect our deep roots in every community we serve — bringing personalized guidance and local expertise to clients across the region.",
                "background_image"=>"uploads/our_office/banner/38d9378abde70f4e0da3e87eb53285a4e866d9f0.jpg"
            ],
           
         ]);
        
    }
}
