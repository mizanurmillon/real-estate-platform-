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

    public function getOurOffice(){
        $ourOfficeBanner=CMS::query()
                ->select(['id','page_name','section_name','background_image','title','description'])
                ->where("page_name",PageEnum::OUR_OFFICE)
                ->where("section_name",SectionEnum::BANNER)
                ->first();
        if(!$ourOfficeBanner){
            return $this->error([],'Our Office Banner Not Found',404);
        }

        $responseData=[
            "ourOfficeBanner"=>$ourOfficeBanner,
        ];

        return $this->success($responseData,"Our Office page Data",200);

    }
}
