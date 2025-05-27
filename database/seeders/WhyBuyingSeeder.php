<?php

namespace Database\Seeders;

use App\Models\CMS;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WhyBuyingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CMS::insert([
                [
                    "page_name"=>"buying",
                    "section_name"=>"why_buying",
                    "title"=>"Local Market Experts",
                    "description"=>"Our team has in-depth knowledge of the neighborhoods, school districts, amenities, and market trends in your area. We know where the best value can be found.",
                    "image_url"=> "uploads/buying/why_buying/why-buying1.jpg",
                ],[
                    "page_name"=>"buying",
                    "section_name"=>"why_buying",
                    "title"=>"Personalized Guidance",
                    "description"=>"We understand that every buyers journey is unique. Thats why we take time to listen carefully to your needs, preferences, and budget.",
                    "image_url"=> "uploads/buying/why_buying/why-buying2.jpg",
                ],[
                    "page_name"=>"buying",
                    "section_name"=>"why_buying",
                    "title"=>"Skilled Negotiators",
                    "description"=>"Our experienced agents are your strongest advocates at the negotiation table. We know how to craft competitive offers, negotiate repairs or credits after inspections, and secure the best possible price and terms.",
                    "image_url"=> "uploads/buying/why_buying/why-buying3.jpg",
                ],[
                    "page_name"=>"buying",
                    "section_name"=>"why_buying",
                    "title"=>"Streamlined Process",
                    "description"=>"We handle the details so you don't have to stress. From helping you get pre-approved with trusted lenders, to arranging home inspections, appraisals, and paperwork, we ensure that every step is coordinated smoothly. ",
                    "image_url"=> "uploads/buying/why_buying/why-buying4.jpg",
                ],




                [
                    "page_name"=>"selling",
                    "section_name"=>"why_selling",
                    "title"=>"Accurate Home Pricing",
                    "description"=>"Getting the right price is the foundation of a successful sale. We conduct a detailed comparative market analysis (CMA), study recent neighborhood sales, assess current market conditions, and analyze your home’s unique features. Our goal is to price your home to attract strong offers quickly without leaving money on the table.",
                    "image_url"=> "uploads/selling/why_selling/why-selling1.jpg",
                ],
                [
                    "page_name"=>"selling",
                    "section_name"=>"why_selling",
                    "title"=>"Powerful Marketing Strategies",
                    "description"=>"Today’s buyers are everywhere online, in-person, and on social media. We create a custom marketing plan using professional photography, virtual tours, drone footage (when applicable), premium online listings (MLS, Zillow, Realtor.com), email campaigns, social media ads, and agent-to-agent networking. This approach ensures maximum visibility and reaches both local buyers and out-of-town investors.",
                    "image_url"=> "uploads/selling/why_selling/why-selling2.jpg",
                ],
                [
                    "page_name"=>"selling",
                    "section_name"=>"why_selling",
                    "title"=>"Expert Home Preparation Advice",
                    "description"=>"First impressions matter. We’ll guide you on the smartest updates, repairs, or staging from enhancing curb appeal and  to painting and light landscaping. We also work with professional stagers (if desired) to highlight your home’s best features, helping buyers fall in love the moment they walk in.",
                    "image_url"=> "uploads/selling/why_selling/why-selling3.jpg",
                ],
                [
                    "page_name"=>"selling",
                    "section_name"=>"why_selling",
                    "title"=>"Negotiation That Protects Your Bottom Line",
                    "description"=>"Our agents are trained negotiators who work fiercely to protect your interests. We navigate multiple-offer situations, negotiate for top dollar, handle inspection or appraisal challenges, and make sure the final deal meets your financial and personal goals.",
                    "image_url"=> "uploads/selling/why_selling/why-selling4.jpg",
                ],
                [
                    "page_name"=>"selling",
                    "section_name"=>"why_selling",
                    "title"=>"Smooth, Stress-Free Process",
                    "description"=>"Selling a home involves dozens of moving parts — showings, offers, inspections, appraisals, and paperwork. We act as your trusted project manager, coordinating everything behind the scenes. You get clear communication, regular updates, and expert guidance, so you can stay focused on your next adventure while we handle the details.",
                    "image_url"=> "uploads/selling/why_selling/why-selling5.jpg",
                ],


            ]);
    }
}
