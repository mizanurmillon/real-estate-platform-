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
    
    public function team_banner(){
        $data=CMS::where("page_name",PageEnum::TEAM)->where("section_name",SectionEnum::TEAM_BANNER)->first();
        
        if(!$data){
            return $this->error([],"Data Not Found",404);
        }

        return $this->success($data,"Team Banner",200);

    }
}
