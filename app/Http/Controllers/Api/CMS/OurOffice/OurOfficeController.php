<?php

namespace App\Http\Controllers\Api\CMS\OurOffice;

use App\Models\CMS;
use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class OurOfficeController extends Controller
{
         use ApiResponse;
    
    public function our_office_banner(){
        $data=CMS::where("page_name",PageEnum::OUR_OFFICE)->where("section_name",SectionEnum::OUR_OFFICE_BANNER)->first();
        
        if(!$data){
            return $this->error([],"Data Not Found",404);
        }

        return $this->success($data,"Our Office Banner",200);

    }
}
