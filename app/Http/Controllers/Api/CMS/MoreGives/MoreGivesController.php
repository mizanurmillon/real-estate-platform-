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
    
    public function more_gives_banner(){
        $data=CMS::where("page_name",PageEnum::MORE_GIVES)->where("section_name",SectionEnum::MORE_GIVES_BANNER)->first();
        
        if(!$data){
            return $this->error([],"Data Not Found",404);
        }

        return $this->success($data,"More Gives Banner",200);

    }
    public function more_gives_purpose(){
        $data=CMS::where("page_name",PageEnum::MORE_GIVES)->where("section_name",SectionEnum::MORE_GIVES_PURPOSE)->first();
        
        if(!$data){
            return $this->error([],"Data Not Found",404);
        }

        return $this->success($data,"More Gives Purposes",200);

    }
    
}
