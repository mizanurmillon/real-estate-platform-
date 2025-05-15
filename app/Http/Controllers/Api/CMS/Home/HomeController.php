<?php

namespace App\Http\Controllers\Api\CMS\Home;

use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    use ApiResponse;
    
    public function home_banner(){
        $data=CMS::where("page_name",PageEnum::HOME)->where("section_name",SectionEnum::HOME_BANNER)->first();
        
        if(!$data){
            return $this->error([],"Data Not Found",404);
        }

        return $this->success($data,"Home Banner",200);

    }
    public function home_choose(){
        $data=CMS::where("page_name",PageEnum::HOME)->where("section_name",SectionEnum::HOME_CHOOSE)->first();
        
        if(!$data){
            return $this->error([],"Data Not Found",404);
        }

        return $this->success($data,"Home Choose",200);

    }

    
}
