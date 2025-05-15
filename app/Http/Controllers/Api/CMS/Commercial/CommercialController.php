<?php

namespace App\Http\Controllers\Api\CMS\Commercial;

use App\Models\CMS;
use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CommercialController extends Controller
{
    use ApiResponse;
    
    public function commercial_banner(){
        $data=CMS::where("page_name",PageEnum::COMMERCIAL)->where("section_name",SectionEnum::COMMERCIAL_BANNER)->first();
        
        if(!$data){
            return $this->error([],"Data Not Found",404);
        }

        return $this->success($data,"Buying Banner",200);

    }
}
