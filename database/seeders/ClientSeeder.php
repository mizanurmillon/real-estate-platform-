<?php

namespace Database\Seeders;

use App\Models\Buyer;
use App\Models\Client;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Client::insert([
            [
                "name"=>"Sarah",
                "speech"=>"MORE Realty made buying our first home an enjoyable experience. They were patient, knowledgeable, and always available for our questions",
                "image"=>"backend\images\testimonial.png",
            ],
            [
                "name"=>"Sarah",
                "speech"=>"MORE Realty made buying our first home an enjoyable experience. They were patient, knowledgeable, and always available for our questions",
                "image"=>"backend\images\testimonial.png",
            ]
            ,[
                "name"=>"Sarah",
                "speech"=>"MORE Realty made buying our first home an enjoyable experience. They were patient, knowledgeable, and always available for our questions",
                "image"=>"backend\images\testimonial.png",
            ],
            [
                "name"=>"Sarah",
                "speech"=>"MORE Realty made buying our first home an enjoyable experience. They were patient, knowledgeable, and always available for our questions",
                "image"=>"backend\images\testimonial.png",
            ],
            [
                "name"=>"Sarah",
                "speech"=>"MORE Realty made buying our first home an enjoyable experience. They were patient, knowledgeable, and always available for our questions",
                "image"=>"backend\images\testimonial.png",
            ],
            [
                "name"=>"Sarah",
                "speech"=>"MORE Realty made buying our first home an enjoyable experience. They were patient, knowledgeable, and always available for our questions",
                "image"=>"backend\images\testimonial.png",
            ]
            ,[
                "name"=>"Sarah",
                "speech"=>"MORE Realty made buying our first home an enjoyable experience. They were patient, knowledgeable, and always available for our questions",
                "image"=>"backend\images\testimonial.png",
            ],
            [
                "name"=>"Sarah",
                "speech"=>"MORE Realty made buying our first home an enjoyable experience. They were patient, knowledgeable, and always available for our questions",
                "image"=>"backend\images\testimonial.png",
            ]
        ]);
    }
}
