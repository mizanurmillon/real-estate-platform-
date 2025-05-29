<?php

namespace App\Http\Controllers\Api\CMS\Join;

use App\Models\CMS;
use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use App\Traits\ApiResponse;
use App\Models\SuccessStory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class JoinController extends Controller
{
    use ApiResponse;

    public function getJoin(){
        $joinBanner=CMS::query()
                ->select(['id','page_name','section_name','background_image','title','description'])
                ->where("page_name",PageEnum::JOIN)
                ->where("section_name",SectionEnum::BANNER)
                ->first();
        if(!$joinBanner){
            return $this->error([],'Join Banner Not Found',404);
        }

        $joinOverview=CMS::query()
                ->select(['id','page_name','section_name','title','description','image_url'])
                ->where("page_name",PageEnum::JOIN)
                ->where("section_name",SectionEnum::OVERVIEW)
                ->first();
        if(!$joinOverview){
            return $this->error([],'Join Overview Not Found',404);
        }

        $whyJoin=CMS::query()
                ->select(['id','page_name','section_name','title','description','sub_title','image_url'])
                ->where("page_name",PageEnum::JOIN)
                ->where("section_name",SectionEnum::JOIN_WHY)
                ->first();
        if(!$whyJoin){
            return $this->error([],'Why Join Not Found',404);
        }

        $whyJoinItems=CMS::query()
                ->select(['id','page_name','section_name','title','description','image_url'])
                ->where("page_name",PageEnum::JOIN)
                ->where("section_name",SectionEnum::JOINS_WHY)
                ->get();
        if($whyJoinItems->isEmpty()){
            return $this->error([],'Why Join items Not Found',404);
        }



        $joinWhyChoose=CMS::query()
                ->select(['id','page_name','section_name','title','description','image_url','button_link','button_text'])
                ->where("page_name",PageEnum::JOIN)
                ->where("section_name",SectionEnum::JOIN_CHOOSE)
                ->first();
        if(!$joinWhyChoose){
            return $this->error([],'Join Choose Not Found',404);
        }

        $joinMission=CMS::query()
                ->select(['id','page_name','section_name','title','description','image_url'])
                ->where("page_name",PageEnum::JOIN)
                ->where("section_name",SectionEnum::JOIN_MISSION)
                ->first();
        if(!$joinMission){
            return $this->error([],'Join Mission Not Found',404);
        }
        $joinMissions=CMS::query()
                ->select(['id','page_name','section_name','title','description','image_url'])
                ->where("page_name",PageEnum::JOIN)
                ->where("section_name",SectionEnum::JOIN_MISSIONS)
                ->get();
        if($joinMissions->isEmpty() ){
            return $this->error([],'Join Missions Not Found',404);
        }





        $successStories=SuccessStory::query()
                    ->select(['id','name','speech','status','image'])
                    ->get();
        if($successStories->isEmpty()){
            return $this->error([],'Success story Not Found',404);
        }

        $responseData=[
            "joinBanner"=>$joinBanner,
            "joinOverview"=>$joinOverview,
            'why_Joins'=>[
                'whyJoin'=>$whyJoin,
                'whyJoinItems'=>$whyJoinItems,
            ],
            'joinWhyChoose'=>$joinWhyChoose,
            'join_missions'=>[
                'joinMission'=>$joinMission,
                'joinMissions' =>$joinMissions,
            ],
            'successStories'=>$successStories,
        ];

        return $this->success($responseData,"Join Page Data",200);


    }
}
