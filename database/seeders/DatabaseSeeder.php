<?php

namespace Database\Seeders;

use App\Http\Controllers\Web\Backend\CMS\UnitedRealState\UnitedRealStateLeaderController;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(UsersTableSeeder::class);
        $this->call(SocialMediaSeeder::class);
        $this->call(SystemSettingSeeder::class);
        $this->call(DynamicPageSeeder::class);
        $this->call(FaqSeeder::class);
        $this->call(BlogsTableSeeder::class);
        $this->call(OurServicesSeeder::class);
        $this->call(OurTeamsSeeder::class);
        $this->call(CountriesSeeder::class);
        $this->call(CitiesSeeder::class);
        $this->call(OurOfficesSeeder::class);
        $this->call(CMSSeeder::class);
        $this->call(HomeChooseSeeder::class);
        $this->call(PageOverviewSeeder::class);
        $this->call(CommercialAndJoinChooseSeeder::class);
        $this->call(WhyBuyingSeeder::class);
        $this->call(JoinMissionSeeder::class);
        $this->call(UnitedIntroduceSeeder::class);
        $this->call(UnitedRealStateLeaderSeeder::class);
        $this->call(AboutMoreGivesSeeder::class);
        $this->call(BuyersSeeder::class);
        $this->call(ClientSeeder::class);
        $this->call(SuccessStorySeeder::class);
        $this->call(TestimonialSeeder::class);
        $this->call(ContactContentSeeder::class);
    }
}
