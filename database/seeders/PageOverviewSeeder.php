<?php

namespace Database\Seeders;

use App\Models\CMS;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PageOverviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CMS::insert([
            [
                "page_name"=>"buying",
                "section_name"=>"overview",
                "title"=>"Selling A Home with MORE Realty",
                "description"=>"Sell Smarter, Faster, and for Top Dollar — With MORE Realty by Your Side
                At MORE Realty, we know that selling your home is more than just a transaction — it’s a major life event. Whether you’re upgrading, downsizing, relocating, or cashing out an investment, we’re here to make sure you get the best results with the least stress.",
                "image_url"=>"uploads/overview/d9713f4ea5f467a2bf49987970fa1c2f039a86ca-min.jpg"
            ],
            [
                "page_name"=>"selling",
                "section_name"=>"overview",
                "title"=>"Buying A Home with MORE Realty",
                "description"=>"Discover the Smartest Way to Buy a Home with MORE Realty by Your Side
                At MORE Realty, we understand that buying a home isn’t just a transaction — it’s a life-changing journey. Whether you’re a first-time home buyer or an experienced investor, we’re here to guide you every step of the way, making sure your experience is smooth, informed, and rewarding.",
                "image_url"=>"uploads/overview/88bd064d542ac7dfb7a0f2425a19b9231ee7fb5b.jpg"
            ],

            [
                "page_name"=>"commercial",
                "section_name"=>"overview",
                "title"=>"Overview",
                "description"=>"At MORE Realty, we offer tailored solutions for clients navigating the commercial real estate market. Whether you're looking to buy, sell, lease, or invest, our team of professionals brings deep market insight, strategic guidance, and unmatched service to every transaction.",
                "image_url"=>"uploads/overview/d085d7ab38300dac7eaff8906f3b54a9ca0f00dd-min.jpg"
            ],
            [
                "page_name"=>"join",
                "section_name"=>"overview",
                "title"=>"Overview",
                "description"=>"A Brokerage That Invests in YOU. At MORE Realty, we believe real estate agents deserve more — more support, more opportunities, and more freedom to thrive. Whether you’re a seasoned agent or just starting your career, we provide the tools, technology, training, and culture to help you grow and succeed.",
                "image_url"=>"uploads/overview/f122a6b57f84d2b2fd321086c8ce5c0b95dce96e-min.jpg"
            ],
            [
                "page_name"=>"more_gives",
                "section_name"=>"overview",
                "title"=>"Introduction:",
                "description"=>"At MORE Realty, we don’t just help people find homes — we believe in building hope, community, and connection. Through MORE Gives, our commitment extends far beyond real estate. We’re here to uplift lives, stand by those in need, and invest in the neighborhoods we proudly serve. We know that even the smallest act of kindness can change someone’s world. That’s why giving back isn’t something we do — it’s who we are.",
                "image_url"=>"uploads/overview/f122a6b57f84d2b2fd321086c8ce5c0b95dce96e-min.jpg"
            ],
            [
                "page_name"=>"united_real_state",
                "section_name"=>"overview",
                "title"=>"Introduction: A Partnership That Elevates Us All",
                "description"=>"At MORE Realty, we're proud to be a part of the United Real Estate network — a forward-thinking organization that’s transforming the real estate industry nationwide. United Real Estate empowers independent brokerages like ours with cutting-edge technology, expansive resources, and a national network — all while allowing us to preserve the values and culture that define our local identity. Together, we bring a seamless experience to clients and a powerful platform for agents to thrive.",
                "image_url"=>""
            ]
        ]);
    }
}

<?php

namespace Database\Seeders;

use App\Models\CMS;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PageOverviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CMS::insert([
            [
                "page_name"=>"buying",
                "section_name"=>"buying_overview",
                "title"=>"Selling A Home with MORE Realty",
                "description"=>"Sell Smarter, Faster, and for Top Dollar — With MORE Realty by Your Side
                At MORE Realty, we know that selling your home is more than just a transaction — it’s a major life event. Whether you’re upgrading, downsizing, relocating, or cashing out an investment, we’re here to make sure you get the best results with the least stress.",
                "image_url"=>"uploads/buying/overview/d9713f4ea5f467a2bf49987970fa1c2f039a86ca-min.jpg"
            ],
            [
                "page_name"=>"selling",
                "section_name"=>"selling_overview",
                "title"=>"Buying A Home with MORE Realty",
                "description"=>"Discover the Smartest Way to Buy a Home with MORE Realty by Your Side
                At MORE Realty, we understand that buying a home isn’t just a transaction — it’s a life-changing journey. Whether you’re a first-time home buyer or an experienced investor, we’re here to guide you every step of the way, making sure your experience is smooth, informed, and rewarding.",
                "image_url"=>"uploads/selling/overview/88bd064d542ac7dfb7a0f2425a19b9231ee7fb5b.jpg"
            ],

            [
                "page_name"=>"commercial",
                "section_name"=>"commercial_overview",
                "title"=>"Overview",
                "description"=>"At MORE Realty, we offer tailored solutions for clients navigating the commercial real estate market. Whether you're looking to buy, sell, lease, or invest, our team of professionals brings deep market insight, strategic guidance, and unmatched service to every transaction.",
                "image_url"=>"uploads/commercial/overview/d085d7ab38300dac7eaff8906f3b54a9ca0f00dd-min.jpg"
            ],
            [
                "page_name"=>"join",
                "section_name"=>"join_overview",
                "title"=>"Overview",
                "description"=>"A Brokerage That Invests in YOU. At MORE Realty, we believe real estate agents deserve more — more support, more opportunities, and more freedom to thrive. Whether you’re a seasoned agent or just starting your career, we provide the tools, technology, training, and culture to help you grow and succeed.",
                "image_url"=>"uploads/commercial/overview/f122a6b57f84d2b2fd321086c8ce5c0b95dce96e-min.jpg"
            ],
        ]);
    }
}
