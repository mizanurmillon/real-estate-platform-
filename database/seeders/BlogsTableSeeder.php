<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BlogsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('blogs')->insert([
            [
                'author' => 'John Doe',
                'author_image' => 'backend/images/Ellipse 4758.svg',
                'title' => 'Title: Blog Title',
                'slug' => generateUniqueSlug('First Blog Post', 'blogs', 'slug'),
                'image' => 'backend/images/Frame 1707482773.png',
                'short_description' => 'Detail: Blog short details about the blog nothing more',
                'description' => "<h3><strong>Market Trends to Watch in 2025:</strong></h3><p>&nbsp;</p><ol><li>Interest Rates Are Stabilizing, But Not Dropping Drastically<br>Following the sharp rises of 2023 and the tapering in 2024, the Federal Reserve has taken a more measured approach this year. Interest rates are hovering between 5.5% to 6.25% for 30-year fixed mortgages, and experts don’t expect major changes in the immediate future. This stability is bringing more predictability for buyers and sellers alike.</li><li>Inventory is Rising—Slowly<br>One of the biggest hurdles over the past few years has been a lack of inventory. In 2025, we're finally seeing a gradual increase in available listings, particularly in suburban and secondary metro areas. While we're not back to pre-pandemic levels, this increase is beginning to ease some of the competition seen in the market in recent years.</li><li>Inventory is Rising—Slowly<br>One of the biggest hurdles over the past few years has been a lack of inventory. In 2025, we're finally seeing a gradual increase in available listings, particularly in suburban and secondary metro areas. While we're not back to pre-pandemic levels, this increase is beginning to ease some of the competition seen in the market in recent years.</li></ol><p>&nbsp;</p><h4><strong>Advice for Buyers:</strong></h4><ul><li>Get Pre-Approved First: In a market where competition still exists, having your financing in place gives you a major edge.</li><li>Work With a Knowledgeable Agent: Navigating the local market requires a partner who knows the neighborhoods, price trends, and negotiation strategies.</li><li>Be Realistic and Ready: Set clear expectations and be ready to act when the right opportunity appears. Waiting too long can mean losing the home to a more prepared buyer.</li></ul><h4><strong>Local Outlook: How MORE Realty is Supporting Buyers and Sellers in 2025</strong></h4><p>At MORE Realty, we’re seeing positive growth in areas across Oregon, Washington, and Idaho. Markets like Eugene, Central Oregon, and Southern Idaho are seeing renewed activity thanks to new developments, infrastructure improvements, and an influx of remote workers seeking a better quality of life. Our agents are equipped with real-time data, hyper-local insight, and advanced marketing tools to ensure our clients stay ahead of the curve.</p><h4>&nbsp;</h4>",
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'author' => 'Jane Smith',
                'author_image' => 'backend/images/Ellipse 4758.svg',
                'title' => 'Second Blog Post',
                'slug' => generateUniqueSlug('Second Blog Post', 'blogs', 'slug'),
                'image' => 'backend/images/Frame 1707482772.png',
                'short_description' => 'This is a short description for the second blog post.',
                'description' => "<h3><strong>Market Trends to Watch in 2025:</strong></h3><p>&nbsp;</p><ol><li>Interest Rates Are Stabilizing, But Not Dropping Drastically<br>Following the sharp rises of 2023 and the tapering in 2024, the Federal Reserve has taken a more measured approach this year. Interest rates are hovering between 5.5% to 6.25% for 30-year fixed mortgages, and experts don’t expect major changes in the immediate future. This stability is bringing more predictability for buyers and sellers alike.</li><li>Inventory is Rising—Slowly<br>One of the biggest hurdles over the past few years has been a lack of inventory. In 2025, we're finally seeing a gradual increase in available listings, particularly in suburban and secondary metro areas. While we're not back to pre-pandemic levels, this increase is beginning to ease some of the competition seen in the market in recent years.</li><li>Inventory is Rising—Slowly<br>One of the biggest hurdles over the past few years has been a lack of inventory. In 2025, we're finally seeing a gradual increase in available listings, particularly in suburban and secondary metro areas. While we're not back to pre-pandemic levels, this increase is beginning to ease some of the competition seen in the market in recent years.</li></ol><p>&nbsp;</p><h4><strong>Advice for Buyers:</strong></h4><ul><li>Get Pre-Approved First: In a market where competition still exists, having your financing in place gives you a major edge.</li><li>Work With a Knowledgeable Agent: Navigating the local market requires a partner who knows the neighborhoods, price trends, and negotiation strategies.</li><li>Be Realistic and Ready: Set clear expectations and be ready to act when the right opportunity appears. Waiting too long can mean losing the home to a more prepared buyer.</li></ul><h4><strong>Local Outlook: How MORE Realty is Supporting Buyers and Sellers in 2025</strong></h4><p>At MORE Realty, we’re seeing positive growth in areas across Oregon, Washington, and Idaho. Markets like Eugene, Central Oregon, and Southern Idaho are seeing renewed activity thanks to new developments, infrastructure improvements, and an influx of remote workers seeking a better quality of life. Our agents are equipped with real-time data, hyper-local insight, and advanced marketing tools to ensure our clients stay ahead of the curve.</p><h4>&nbsp;</h4>",
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'author' => 'MD Smith',
                'author_image' => 'backend/images/Ellipse 4758.svg',
                'title' => 'New Blog Post',
                'slug' => generateUniqueSlug('New Blog Post', 'blogs', 'slug'),
                'image' => 'backend/images/Frame 1707482769.png',
                'short_description' => 'This is a short description for the second blog post.',
                'description' => "<h3><strong>Market Trends to Watch in 2025:</strong></h3><p>&nbsp;</p><ol><li>Interest Rates Are Stabilizing, But Not Dropping Drastically<br>Following the sharp rises of 2023 and the tapering in 2024, the Federal Reserve has taken a more measured approach this year. Interest rates are hovering between 5.5% to 6.25% for 30-year fixed mortgages, and experts don’t expect major changes in the immediate future. This stability is bringing more predictability for buyers and sellers alike.</li><li>Inventory is Rising—Slowly<br>One of the biggest hurdles over the past few years has been a lack of inventory. In 2025, we're finally seeing a gradual increase in available listings, particularly in suburban and secondary metro areas. While we're not back to pre-pandemic levels, this increase is beginning to ease some of the competition seen in the market in recent years.</li><li>Inventory is Rising—Slowly<br>One of the biggest hurdles over the past few years has been a lack of inventory. In 2025, we're finally seeing a gradual increase in available listings, particularly in suburban and secondary metro areas. While we're not back to pre-pandemic levels, this increase is beginning to ease some of the competition seen in the market in recent years.</li></ol><p>&nbsp;</p><h4><strong>Advice for Buyers:</strong></h4><ul><li>Get Pre-Approved First: In a market where competition still exists, having your financing in place gives you a major edge.</li><li>Work With a Knowledgeable Agent: Navigating the local market requires a partner who knows the neighborhoods, price trends, and negotiation strategies.</li><li>Be Realistic and Ready: Set clear expectations and be ready to act when the right opportunity appears. Waiting too long can mean losing the home to a more prepared buyer.</li></ul><h4><strong>Local Outlook: How MORE Realty is Supporting Buyers and Sellers in 2025</strong></h4><p>At MORE Realty, we’re seeing positive growth in areas across Oregon, Washington, and Idaho. Markets like Eugene, Central Oregon, and Southern Idaho are seeing renewed activity thanks to new developments, infrastructure improvements, and an influx of remote workers seeking a better quality of life. Our agents are equipped with real-time data, hyper-local insight, and advanced marketing tools to ensure our clients stay ahead of the curve.</p><h4>&nbsp;</h4>",
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
