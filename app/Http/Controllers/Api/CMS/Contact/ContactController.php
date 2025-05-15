<?php

namespace App\Http\Controllers\Api\CMS\Contact;

use App\Models\CMS;
use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ContactController extends Controller
{
    use ApiResponse;
    
    public function contact_banner(){
        $data=CMS::where("page_name",PageEnum::CONTACT)->where("section_name",SectionEnum::CONTACT_BANNER)->first();
        
        if(!$data){
            return $this->error([],"Data Not Found",404);
        }

        return $this->success($data,"Buying Banner",200);

    }
}
