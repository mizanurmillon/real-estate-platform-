<?php

namespace App\Http\Controllers\Api\CMS\Selling;

use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\CMS;
use App\Models\SystemSetting;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class SellingController extends Controller
{
        use ApiResponse;

    public function getSelling(){
        $sellingBanner=CMS::query()
                ->select(['id','page_name','section_name','background_image','title','description'])
                ->where("page_name",PageEnum::SELLING)
                ->where("section_name",SectionEnum::BANNER)
                ->first();
        if(!$sellingBanner){
            return $this->error([],'Selling Banner Not Found',404);
        }

        $sellingOverview=CMS::query()
                ->select(['id','page_name','section_name','title','description','image_url'])
                ->where("page_name",PageEnum::SELLING)
                ->where("section_name",SectionEnum::OVERVIEW)
                ->first();
        if(!$sellingOverview){
            return $this->error([],'Selling Overview Not Found',404);
        }

        $contact=SystemSetting::query()
                ->select(['id','address','email','phone'])
                ->first();
        if(!$contact){
            return $this->error([],'Contact  Not Found',404);
        }


        $whySelling=CMS::query()
                ->select(['id','page_name','section_name','title','description','image_url'])
                ->where("page_name",PageEnum::SELLING)
                ->where("section_name",SectionEnum::WHY_SELLING)
                ->get();
        if($whySelling->isEmpty()){
            return $this->error([],'Why Selling  Not Found',404);
        }

        $sellingClients=Client::query()
                    ->select(['id','name','speech','status','image'])
                    ->get();
        if($sellingClients->isEmpty()){
            return $this->error([],'Selling Client Not Found',404);
        }

        $responseData=[
            "selling_banner"=>$sellingBanner,
            "selling_overview"=>$sellingOverview,
            'why_sellinging'=>$whySelling,
            'contact' =>$contact,
            'selling_clients'=>$sellingClients,
        ];

        return $this->success($responseData,"Selling Page Data",200);
    }
}
