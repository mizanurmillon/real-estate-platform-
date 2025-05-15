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
    
    public function united_real_state_banner(){
        $data=CMS::where("page_name",PageEnum::UNITED_REAL_STATE)->where("section_name",SectionEnum::UNITED_REAL_STATE_BANNER)->first();
        
        if(!$data){
            return $this->error([],"Data Not Found",404);
        }

        return $this->success($data,"United Real State Banner",200);

    }
}
