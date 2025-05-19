<?php

namespace App\Http\Controllers\Api\CMS\UnitedRealState;

use App\Models\CMS;
use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class UnitedRealStateController extends Controller
{
        use ApiResponse;

    public function getUniteRealState(){
       $unitedRealStateBanner=CMS::query()
                ->select(['id','page_name','section_name','background_image','title','description'])
                ->where("page_name",PageEnum::UNITED_REAL_STATE)
                ->where("section_name",SectionEnum::BANNER)
                ->first();

        if(!$unitedRealStateBanner){
            return $this->error([],'United Real state Banner Not Found',404);
        }

        $leader=CMS::query()
                ->select(['id','page_name','section_name','title','description','image_url','sub_title'])
                ->where("page_name",PageEnum::UNITED_REAL_STATE)
                ->where("section_name",SectionEnum::UNITED_REAL_STATE_LEADER)
                ->first();
        if(!$leader){
            return $this->error([],'United Real state leader Not Found',404);
        }

        $unitedIntroduce=CMS::query()
                ->select(['id','page_name','section_name','title','description'])
                ->where("page_name",PageEnum::UNITED_REAL_STATE)
                ->where("section_name",SectionEnum::UNITED_REAL_STATE_INTRODUCE)
                ->first();
        if(!$unitedIntroduce){
            return $this->error([],'United Real state Introduce Overview Not Found',404);
        }
        $unitedIntroduces=CMS::query()
                ->select(['id','page_name','section_name','title','description','image_url'])
                ->where("page_name",PageEnum::UNITED_REAL_STATE)
                ->where("section_name",SectionEnum::UNITED_REAL_STATE_INTRODUCES)
                ->get();
        if(!$unitedIntroduces){
            return $this->error([],'United Real state Introduces Overview Not Found',404);
        }



        $responseData=[
            "unitedRealStateBanner"=>$unitedRealStateBanner,
            'united_real_state_introduces'=>[
                'unitedIntroduce'=>$unitedIntroduce,
                'unitedIntroduces' => $unitedIntroduces,
            ],
            "leader"=>$leader,
        ];

        return $this->success($responseData,"United Real State Page data",200);

    }
}
