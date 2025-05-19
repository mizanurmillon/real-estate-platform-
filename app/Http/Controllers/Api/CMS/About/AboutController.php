<?php

namespace App\Http\Controllers\Api\CMS\About;

use App\Models\CMS;
use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AboutController extends Controller
{
    use ApiResponse;

    public function getAbout(){
        $aboutBanner=CMS::query()
                ->select(['id','page_name','section_name','background_image','title','description'])
                ->where("page_name",PageEnum::ABOUT)
                ->where("section_name",SectionEnum::BANNER)
                ->first();
        if(!$aboutBanner){
            return $this->error([],'About Banner Not Found',404);
        }

        $aboutMoreGives=CMS::query()
                ->select(['id','page_name','section_name','image_url','title','description','sub_title','sub_description'])
                ->where("page_name",PageEnum::ABOUT)
                ->where("section_name",SectionEnum::ABOUT_MORE_GIVES)
                ->first();
        if(!$aboutMoreGives){
            return $this->error([],'About More Gives Not Found',404);
        }




        $responseData=[
            "aboutBanner"=>$aboutBanner,
            "aboutMoreGives"=>$aboutMoreGives,
        ];

        return $this->success($responseData,"About Page Data",200);

    }
}
