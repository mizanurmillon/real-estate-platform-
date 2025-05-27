<?php

namespace Database\Seeders;

use App\Models\CMS;
use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ContactContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CMS::insert([
            [
                'page_name' => PageEnum::CONTACT,
                'section_name' => SectionEnum::CONTACT_CONTENT,
                'title' => 'Stay Connected & Elevate Your Real Estate Journey with Confidence',
                'description' => "Our Real Estate CRM system empowers you with deeper insights, seamless automation, and data-driven strategies—all in one place. Submit your details below, and let's elevate your real estate journey together!",
            ],
            [
                'page_name' => PageEnum::MORE_GIVES,
                'section_name' => SectionEnum::MORE_GIVES_CONTACT,
                'title' => 'Join Us or Partner With Us',
                'description' => "MORE Gives is powered by the hearts of our agents, clients, and partners. Whether you’re a nonprofit leader, a school coordinator, or just someone who wants to make a difference — we’d love to hear from you.",
            ],
        ]);
    }
}
