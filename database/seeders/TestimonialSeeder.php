<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Testimonial::insert([
            [
                "name"=>"Sarah",
                "rating"=>4,
                "speech"=>"MORE Realty made buying our first home an enjoyable experience. They were patient, knowledgeable, and always available for our questions",
                "image"=>"backend/images/testimonial.png",
            ],
            [
                "name"=>"Sarah",
                "rating"=>4,
                "speech"=>"MORE Realty made buying our first home an enjoyable experience. They were patient, knowledgeable, and always available for our questions",
                "image"=>"backend/images/testimonial.png",
            ]
            ,[
                "name"=>"Sarah",
                "rating"=>4,
                "speech"=>"MORE Realty made buying our first home an enjoyable experience. They were patient, knowledgeable, and always available for our questions",
                "image"=>"backend/images/testimonial.png",
            ],
            [
                "name"=>"Sarah",
                "rating"=>4,
                "speech"=>"MORE Realty made buying our first home an enjoyable experience. They were patient, knowledgeable, and always available for our questions",
                "image"=>"backend/images/testimonial.png",
            ]
        ]);
    }
}
