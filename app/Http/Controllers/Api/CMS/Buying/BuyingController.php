<?php

namespace App\Http\Controllers\Api\CMS\Buying;

use App\Models\CMS;
use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BuyingController extends Controller
{
    use ApiResponse;
    
    public function buying_banner(){
        $data=CMS::where("page_name",PageEnum::BUYING)->where("section_name",SectionEnum::BUYING_BANNER)->first();
        
        if(!$data){
            return $this->error([],"Data Not Found",404);
        }

        return $this->success($data,"Buying Banner",200);

    }
}
