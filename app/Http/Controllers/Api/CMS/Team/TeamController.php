<?php

namespace App\Http\Controllers\Api\CMS\Team;

use App\Models\CMS;
use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TeamController extends Controller
{
    use ApiResponse;

    public function getTeam(){
        $teamBanner=CMS::query()
                ->select(['id','page_name','section_name','background_image','title','description'])
                ->where("page_name",PageEnum::TEAM)
                ->where("section_name",SectionEnum::BANNER)
                ->first();
        if(!$teamBanner){
            return $this->error([],'Team Banner Not Found',404);
        }

        $responseData=[
            "teamBanner"=>$teamBanner,
        ];

        return $this->success($responseData,"Team Page Data",200);

    }
}
