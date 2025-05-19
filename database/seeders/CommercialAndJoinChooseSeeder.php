<?php

namespace Database\Seeders;

use App\Models\CMS;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CommercialAndJoinChooseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CMS::insert([
            [
                "page_name"=>"commercial",
                "section_name"=>"commercial_choose",
                "title"=>"Why Choose MORE Realty for Commercial Deals",
                "description"=>"<ol><li><strong>Decades of Combined Experience: </strong>Our seasoned team brings years of hands-on experience in the commercial sector. We've navigated complex deals, market shifts, and high-stakes negotiations—equipping us to serve your needs with confidence and precision.</li><li><strong>In-Depth Market : </strong>Analysis: We don’t rely on guesswork. Our team uses the latest tools and data to provide thorough market insights, comparative property evaluations, and investment forecasts—ensuring you make decisions rooted in real-world trends and financial clarity.</li><li><strong>Strong Negotiation Expertise: </strong>Your success is our priority. Whether you're buying, selling, or leasing, we advocate fiercely on your behalf, negotiating favorable terms that protect your bottom line and long-term interests.</li><li><strong>Widespread Network &amp; Resources: &nbsp;</strong>With access to an expansive network of property owners, investors, developers, and brokers, we open doors to off-market deals, exclusive listings, and partnership opportunities you won’t find on public platforms.</li><li><strong>Client-Centered Strategy : </strong>Every client is unique—and so is our approach. We take time to understand your specific goals, whether that’s maximizing ROI, finding the ideal location, or streamlining your portfolio. Our service is tailored, transparent, and always aligned with your business objectives.</li></ol>",
                "button_text"=>null,
                "button_link"=>null,
                "image_url"=>"backend/images/8054f9a0cf8d7dd31414d5646af94f3b8addc54b.jpg"
            ],
            [
                "page_name"=>"join",
                "section_name"=>"join_choose",
                "title"=>"WHY CHOOSE MORE",
                "description"=>"<p>$129.99/MONTH&nbsp; |&nbsp; $495 TRANSACTION FEE&nbsp; |&nbsp; $4950 CAP&nbsp;</p><p><strong>FREE E&amp;O • NO HIDDEN FEES • NO FRANCHISE FEES • NO DESK FEES&nbsp;</strong></p><p>We pride ourselves on offering GREAT SUPPORT with cutting-edge tools, training, leads programs, classes, and assistance to help you be successful. As a result, we are able to offer the best of what you need!&nbsp;</p><p><strong>PLUS you keep 100% of YOUR commissions!</strong></p>",
                "button_text"=>"Button Text",
                "button_link"=>"www.morerealty.com",
                "image_url"=>"backend/images/c5e988c8d2e4309c16c50edd7adce050f5012a73.png"
            ],
        ]);
    }
}
