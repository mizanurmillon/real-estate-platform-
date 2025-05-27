<?php

namespace App\Http\Controllers\Api\CMS\MoreGives;

use App\Models\CMS;
use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MoreGivesController extends Controller
{
    use ApiResponse;

    public function getMoreGives(){

         $moreGivesBanner=CMS::query()
                ->select(['id','page_name','section_name','background_image','title','description'])
                ->where("page_name",PageEnum::MORE_GIVES)
                ->where("section_name",SectionEnum::BANNER)
                ->first();

        if(!$moreGivesBanner){
            return $this->error([],'More Gives Banner Not Found',404);
        }

        $moreGivesPurpose=CMS::query()
                ->select(['id','page_name','section_name','title','description','section_image1','section_image2','section_image3','section_image4'])
                ->where("page_name",PageEnum::MORE_GIVES)
                ->where("section_name",SectionEnum::MORE_GIVES_PURPOSE)
                ->first();
        if(!$moreGivesPurpose){
            return $this->error([],'More Gives Purpose Not Found',404);
        }

        $moreGivesOverview=CMS::query()
                ->select(['id','page_name','section_name','title','description','image_url'])
                ->where("page_name",PageEnum::MORE_GIVES)
                ->where("section_name",SectionEnum::OVERVIEW)
                ->first();
        if(!$moreGivesOverview){
            return $this->error([],'More GIves Overview Not Found',404);
        }


        $moreGivesContact=CMS::query()
                ->select(['id','page_name','section_name','title','description'])
                ->where("page_name",PageEnum::MORE_GIVES)
                ->where("section_name",SectionEnum::MORE_GIVES_CONTACT)
                ->first();
        if(!$moreGivesContact){
            return $this->error([],'More Gives Contact Not Found',404);
        }



        $responseData=[
            "moreGivesBanner"=>$moreGivesBanner,
            'moreGivesOverview'=>$moreGivesOverview,
            "moreGivesPurpose"=>$moreGivesPurpose,
            'moreGivesContact'=>$moreGivesContact
        ];

        return $this->success($responseData,"More Give Page data",200);

    }


}
