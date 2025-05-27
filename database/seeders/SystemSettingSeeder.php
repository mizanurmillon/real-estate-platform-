<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SystemSetting::insert([
            [
                'id'             => 1,
                'title'          => 'The Title',
                'email'          => 'support@gmail.com',
                'system_name'    => 'morerealty',
                'copyright_text' => 'Copyright © 2017 - 2024 DESIGN AND DEVELOPED BY ❤️',
                'address'        =>'16037 SW Upper Boones Ferry RD Suite 150, Tigard, OR, 97224',
                'phone'          =>'+1(877) 344-6673',
                'footer_logo'    =>'backend/images/footer_logo.png',
                'logo'           => 'backend/images/logo.png',
                'favicon'        => 'backend/images/logo.png',
                'opening_hour'   => '9:00 AM - 5:00 PM',
                'description'    => null,
                'created_at'     => Carbon::now(),
            ],
        ]);
        

    }
}
