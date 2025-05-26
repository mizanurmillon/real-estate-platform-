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
                "description"=>"<p>United Real Estate is one of the fastest-growing real estate companies in the country, serving over 18,000 agents across 100+ offices. The company is committed to reshaping the future of real estate through:&nbsp;</p><ul><li>✅ A modern, agent-centric business model&nbsp;</li><li>✅ Comprehensive training &amp; education programs&nbsp;</li><li>✅ Cloud-based productivity platforms&nbsp;</li><li>✅ National marketing exposure&nbsp;</li><li>✅ Powerful data and analytics tools&nbsp;</li></ul><p>United’s mission is clear: to support agents with freedom, flexibility, and the tools they need to succeed in any market.</p>",
                "image_url"=>"backend/imges/8054f9a0cf8d7dd31414d5646af94f3b8addc54b.jpg"
            ],
            [
                'page_name'=>"united_real_state",
                "section_name"=>"united_real_state_introduces",
                "title"=>"Why This Matters to You",
                "description"=>"<p>🔹 For Clients<br>Our affiliation with United Real Estate means you receive the personalized service of a local team backed by the resources of a national brand. Whether you're buying, selling, or investing, you gain access to:<br>Nationwide exposure for listings&nbsp;</p><ul><li>Smarter, faster transaction tools.&nbsp;</li><li>Agents empowered by real-time data and technology.&nbsp;</li><li>Seamless collaboration across markets.</li></ul><p>🔹For Agents<br>United’s platform enables our agents to keep more of what they earn while enjoying best-in-class support, including:</p><ul><li>100% commission model options</li><li>Free or low-cost tech tools and marketing support</li><li>National referral opportunities</li><li>Extensive training &amp; masterminds</li><li>Broker support without micromanagement</li></ul>",
                "image_url"=>"backend/imges/8054f9a0cf8d7dd31414d5646af94f3b8addc54b.jpg"
            ],
            [
                'page_name'=>"united_real_state",
                "section_name"=>"united_real_state_introduces",
                "title"=>"Powered by Innovation",
                "description"=>"<p>United Real Estate provides a proprietary, cloud-based platform that supports agents in:<br>Managing transactions securely<br>Automating marketing campaigns<br>Generating leads with predictive analytics<br>Collaborating with teams from anywhere<br>Tracking performance and goals in real time<br><br>This technology gives agents more time to focus on what matters most — their clients.</p>",
                "image_url"=>"backend/imges/8054f9a0cf8d7dd31414d5646af94f3b8addc54b.jpg"
            ],
        ]);
    }
}
