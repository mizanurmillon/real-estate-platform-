<?php

namespace Database\Seeders;

use App\Models\Buyer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BuyersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Buyer::insert([
            [
                "name"=>"Sarah",
                "speech"=>"MORE Realty made buying our first home an enjoyable experience. They were patient, knowledgeable, and always available for our questions",
                "image"=>"backend\images\d2f4e758355c0f1aa01cd8eca28d7a45d9a63a40.png",
            ],
            [
                "name"=>"Sarah",
                "speech"=>"MORE Realty made buying our first home an enjoyable experience. They were patient, knowledgeable, and always available for our questions",
                "image"=>"backend\images\d2f4e758355c0f1aa01cd8eca28d7a45d9a63a40.png",
            ]
            ,[
                "name"=>"Sarah",
                "speech"=>"MORE Realty made buying our first home an enjoyable experience. They were patient, knowledgeable, and always available for our questions",
                "image"=>"backend\images\d2f4e758355c0f1aa01cd8eca28d7a45d9a63a40.png",
            ],
            [
                "name"=>"Sarah",
                "speech"=>"MORE Realty made buying our first home an enjoyable experience. They were patient, knowledgeable, and always available for our questions",
                "image"=>"backend\images\d2f4e758355c0f1aa01cd8eca28d7a45d9a63a40.png",
            ]
        ]);
    }
}
