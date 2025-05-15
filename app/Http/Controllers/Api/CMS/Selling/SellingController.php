<?php

namespace App\Http\Controllers\Api\CMS\Selling;

use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class SellingController extends Controller
{
        use ApiResponse;
    
    public function selling_banner(){
        $data=CMS::where("page_name",PageEnum::SELLING)->where("section_name",SectionEnum::SELLING_BANNER)->first();
        
        if(!$data){
            return $this->error([],"Data Not Found",404);
        }

        return $this->success($data,"Buying Banner",200);

    }
}
