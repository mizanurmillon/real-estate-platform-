<?php

namespace Database\Seeders;

use App\Models\SuccessStory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SuccessStorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SuccessStory::insert([
            [
                "name"=>"Sarah",
                "speech"=>"MORE Realty made buying our first home an enjoyable experience. They were patient, knowledgeable, and always available for our questions",
                "image"=>"backend/images/testimonial.png",
            ],
            [
                "name"=>"Sarah",
                "speech"=>"MORE Realty made buying our first home an enjoyable experience. They were patient, knowledgeable, and always available for our questions",
                "image"=>"backend/images/testimonial.png",
            ]
            ,[
                "name"=>"Sarah",
                "speech"=>"MORE Realty made buying our first home an enjoyable experience. They were patient, knowledgeable, and always available for our questions",
                "image"=>"backend/images/testimonial.png",
            ],
            [
                "name"=>"Sarah",
                "speech"=>"MORE Realty made buying our first home an enjoyable experience. They were patient, knowledgeable, and always available for our questions",
                "image"=>"backend/images/testimonial.png",
            ],
            [
                "name"=>"Sarah",
                "speech"=>"MORE Realty made buying our first home an enjoyable experience. They were patient, knowledgeable, and always available for our questions",
                "image"=>"backend/images/testimonial.png",
            ],
        ]);
    }
}
