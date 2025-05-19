<?php

namespace App\Http\Controllers\Api\CMS\Buying;

use App\Models\CMS;
use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Buyer;

class BuyingController extends Controller
{
    use ApiResponse;

    public function getBuying(){
        $buyingBanner=CMS::query()
                ->select(['id','page_name','section_name','background_image','title','description'])
                ->where("page_name",PageEnum::BUYING)
                ->where("section_name",SectionEnum::BANNER)
                ->first();

        if(!$buyingBanner){
            return $this->error([],'Buying Banner Not Found',404);
        }

        $buyingOverview=CMS::query()
                ->select(['id','page_name','section_name','title','description','image_url'])
                ->where("page_name",PageEnum::BUYING)
                ->where("section_name",SectionEnum::OVERVIEW)
                ->first();
        if(!$buyingOverview){
            return $this->error([],'Buying Overview Not Found',404);
        }

        $whyBuying=CMS::query()
                ->select(['id','page_name','section_name','title','description','image_url'])
                ->where("page_name",PageEnum::BUYING)
                ->where("section_name",SectionEnum::WHY_BUYING)
                ->get();
        if($whyBuying->isEmpty()){
            return $this->error([],'Why Buying  Not Found',404);
        }

        $BuyingBuyers=Buyer::query()
                    ->select(['id','name','speech','status','image'])
                    ->get();
        if($BuyingBuyers->isEmpty()){
            return $this->error([],'Home Faq Not Found',404);
        }
        $responseData=[
            "buying_banner"=>$buyingBanner,
            "buying_overview"=>$buyingOverview,
            'why_buying'=>$whyBuying,
            'buying_buyers'=>$BuyingBuyers,
        ];

        return $this->success($responseData,"Buying Page Data",200);
    }
}
