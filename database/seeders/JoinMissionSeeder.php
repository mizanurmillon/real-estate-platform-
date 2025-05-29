<?php

namespace Database\Seeders;

use App\Models\CMS;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class JoinMissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CMS::insert([
            [
                "page_name"=>"join",
                "section_name"=>"join_mission",
                "title"=> "<h4>Join <strong>MORE Realty</strong> Where Your Success Becomes Our Mission</h4>",
                "description"=>"Unlock your potential with a brokerage that puts agents first. We provide the tools, training, and support you need to elevate your career and income.",
                "image_url"=>"backend/images/mission.jpg",
                "sub_title"=>null
            ],
            [
                "page_name"=>"join",
                "section_name"=>"join_missions",
                "title"=> "Competitive Commissions & Low Fees",
                "description"=>"We believe you should keep more of what you earn. Our generous commission plans, low fees, and transparent structure help you maximize your income while minimizing costs.",
                "image_url"=>"backend/images/low-fees.png",
                "sub_title"=>null
            ],
            [
                "page_name"=>"join",
                "section_name"=>"join_missions",
                "title"=> " Cutting-Edge Technology & Tools",
                "description"=>"Stay ahead of the competition with our suite of modern tools — from CRM and marketing automation to virtual tours and lead-generation platforms. We equip you to work smarter and grow faster.",
                "image_url"=>"backend/images/tool.png",
                "sub_title"=>null
            ],
            [
                "page_name"=>"join",
                "section_name"=>"join_missions",
                "title"=> "Expert Coaching & Continuous Learning",
                "description"=>"Whether you’re a new agent or a top producer, you’ll have access to mentorship, ongoing training, workshops, and masterminds designed to sharpen your skills and expand your business.",
                "image_url"=>"backend/images/learning.png",
                "sub_title"=>null
            ],
            [
                "page_name"=>"join",
                "section_name"=>"join_missions",
                "title"=> "Supportive Culture & Community",
                "description"=>"At MORE Realty, you’re not just another agent you’re family. You’ll join a collaborative team of like-minded professionals, sharing knowledge, referrals, and encouragement every step of the way.",
                "image_url"=>"backend/images/support.png",
                "sub_title"=>null
            ],





            [
                "page_name"=>"join",
                "section_name"=>"join_why",
                "title"=> "Why Join MORE Realty",
                "sub_title"=>"Empowering Agents. Elevating Careers.",
                "description"=>"At MORE Realty, we believe in giving agents MORE—more support, more flexibility, more opportunity to grow. Whether you're a seasoned professional or just starting your real estate journey, here’s why you should join the team that's redefining success in real estate:",
                "image_url"=>"backend/images/why-join.jpg",
            ],


            [
                "page_name"=>"join",
                "section_name"=>"joins_why",
                "title"=> "Generous Commission Plans",
                "description"=>"We offer competitive and flexible commission structures designed to help you keep more of your hard-earned income.",
                "image_url"=>"backend/images/commission.png",
                "sub_title"=>null
            ],
            [
                "page_name"=>"join",
                "section_name"=>"joins_why",
                "title"=> "Cutting-Edge Technology",
                "description"=>"From CRM systems and marketing platforms to lead generation tools and virtual tour software, we equip you with everything you need to work smarter, not harder.",
                "image_url"=>"backend/images/tech.png",
                "sub_title"=>null
            ],
            [
                "page_name"=>"join",
                "section_name"=>"joins_why",
                "title"=> "Top-Notch Training & Mentorship",
                "description"=>"We provide new agent onboarding, ongoing workshops, coaching programs, and access to industry experts — so you can sharpen your skills and grow your business.",
                "image_url"=>"backend/images/train-mentor.png",
                "sub_title"=>null
            ],
            [
                "page_name"=>"join",
                "section_name"=>"joins_why",
                "title"=> "Unmatched Marketing Support",
                "description"=>"Get professional branding, customizable marketing templates, social media assets, listing promotion tools, and access to expert marketing advisors.",
                "image_url"=>"backend/images/market-support.png",
                "sub_title"=>null
            ],
            [
                "page_name"=>"join",
                "section_name"=>"joins_why",
                "title"=> "Collaborative & Positive Culture",
                "description"=>"We’re not just a brokerage — we’re a family. Join a supportive network of agents who share ideas, referrals, and encouragement every step of the way.",
                "image_url"=>"backend/images/culture.png",
                "sub_title"=>null
            ],
            [
                "page_name"=>"join",
                "section_name"=>"joins_why",
                "title"=> "Flexible Work Style",
                "description"=>"Whether you prefer working from home, in the field, or from one of our offices, we give you the freedom to run your business your way.",
                "image_url"=>"backend/images/flex-work.png",
                "sub_title"=>null
            ],


            [
                "page_name"=>"commercial",
                "section_name"=>"commercial_properties",
                "title"=> "Office Spaces",
                "description"=>"Corporate offices, medical suites, executive buildings",
                "image_url"=>"backend/images/office.png",
                "sub_title"=>null
            ],
            [
                "page_name"=>"commercial",
                "section_name"=>"commercial_properties",
                "title"=> "Retail Properties",
                "description"=>"Storefronts, shopping centers, high-traffic retail corridors",
                "image_url"=>"backend/images/retail.png",
                "sub_title"=>null
            ],
            [
                "page_name"=>"commercial",
                "section_name"=>"commercial_properties",
                "title"=> "Industrial Facilities",
                "description"=>"Warehouses, flex spaces, and distribution centers",
                "image_url"=>"backend/images/industry.png",
                "sub_title"=>null
            ],
            [
                "page_name"=>"commercial",
                "section_name"=>"commercial_properties",
                "title"=> "Multi-Family Units",
                "description"=>"Duplexes, triplexes, and large apartment complexes",
                "image_url"=>"backend/images/multi-unit.png",
                "sub_title"=>null
            ],
            [
                "page_name"=>"commercial",
                "section_name"=>"commercial_properties",
                "title"=> "LAND",
                "description"=>"Raw, zoned, or development-ready land for commercial use",
                "image_url"=>"backend/images/land.png",
                "sub_title"=>null
            ],
            [
                "page_name"=>"commercial",
                "section_name"=>"commercial_properties",
                "title"=> "Special Use Properties",
                "description"=>"Hospitality, healthcare, and mixed-use buildings",
                "image_url"=>"backend/images/hospital.png",
                "sub_title"=>null
            ],


            [
                "page_name"=>"commercial",
                "section_name"=>"commercial_choose",
                "title"=> "Why Choose MORE Realty for Commercial Deals",
                "description"=>"<ol><li><strong>Decades of Combined Experience:</strong> Our seasoned team brings years of hands-on experience in the commercial sector. We've navigated complex deals, market shifts, and high-stakes negotiations—equipping us to serve your needs with confidence and precision.</li><li><br><strong>In-Depth Market Analysis:</strong> We don’t rely on guesswork. Our team uses the latest tools and data to provide thorough market insights, comparative property evaluations, and investment forecasts—ensuring you make decisions rooted in real-world trends and financial clarity.</li><li><br><strong>Strong Negotiation Expertise:</strong> Your success is our priority. Whether you're buying, selling, or leasing, we advocate fiercely on your behalf, negotiating favorable terms that protect your bottom line and long-term interests.</li><li><br><strong>Widespread Network &amp; Resources:&nbsp;</strong>With access to an expansive network of property owners, investors, developers, and brokers, we open doors to off-market deals, exclusive listings, and partnership opportunities you won’t find on public platforms.</li><li><br><strong>Client-Centered Strategy :</strong> Every client is unique—and so is our approach. We take time to understand your specific goals, whether that’s maximizing ROI, finding the ideal location, or streamlining your portfolio. Our service is tailored, transparent, and always aligned with your business objectives.</li></ol>",
                "image_url"=>"backend/images/8054f9a0cf8d7dd31414d5646af94f3b8addc54b.jpg",
                "sub_title"=>null
            ],




        ]);
    }
}
