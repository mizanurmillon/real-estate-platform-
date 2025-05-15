<?php

namespace App\Http\Controllers\Api\CMS\Join;

use App\Models\CMS;
use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class JoinController extends Controller
{
    use ApiResponse;
    
    public function join_banner(){
        $data=CMS::where("page_name",PageEnum::JOIN)->where("section_name",SectionEnum::JOIN_BANNER)->first();
        
        if(!$data){
            return $this->error([],"Data Not Found",404);
        }

        return $this->success($data,"Join Banner",200);

    }
}
