<?php

namespace App\Http\Controllers\Api\CMS\Commercial;

use App\Models\CMS;
use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\SuccessStory;

class CommercialController extends Controller
{
    use ApiResponse;

    public function getCommercial(){
        $commercialBanner=CMS::query()
                ->select(['id','page_name','section_name','background_image','title','description'])
                ->where("page_name",PageEnum::COMMERCIAL)
                ->where("section_name",SectionEnum::BANNER)
                ->first();
        if(!$commercialBanner){
            return $this->error([],'Commercial Banner Not Found',404);
        }

        $commercialOverview=CMS::query()
                ->select(['id','page_name','section_name','title','description','image_url'])
                ->where("page_name",PageEnum::COMMERCIAL)
                ->where("section_name",SectionEnum::OVERVIEW)
                ->first();
        if(!$commercialOverview){
            return $this->error([],'Commercial Overview Not Found',404);
        }

        $commercialProperties=CMS::query()
                ->select(['id','page_name','section_name','title','description','image_url'])
                ->where("page_name",PageEnum::COMMERCIAL)
                ->where("section_name",SectionEnum::COMMERCIAL_PROPERTIES)
                ->get();
        if($commercialProperties->isEmpty()){
            return $this->error([],'Commercial Properties Not Found',404);
        }
        $commercialChoose=CMS::query()
                ->select(['id','page_name','section_name','title','description','image_url'])
                ->where("page_name",PageEnum::COMMERCIAL)
                ->where("section_name",SectionEnum::COMMERCIAL_CHOOSE)
                ->first();
        if(!$commercialChoose){
            return $this->error([],'Commercial Choose Not Found',404);
        }

        $successStories=SuccessStory::query()
                    ->select(['id','name','speech','status','image'])
                    ->get();
        if($successStories->isEmpty()){
            return $this->error([],'Success story Not Found',404);
        }

        $responseData=[
            "commercial_banner"=>$commercialBanner,
            "commercial_overview"=>$commercialBanner,
            'commercial_properties'=>$commercialProperties,
            'commercial_chooose'=>$commercialChoose,
            'success_stories'=>$successStories,
        ];

        return $this->success($responseData,"Commercial Page Data",200);

    }
}
