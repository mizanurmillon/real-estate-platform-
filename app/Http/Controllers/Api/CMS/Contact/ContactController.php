<?php

namespace App\Http\Controllers\Api\CMS\Contact;

use App\Models\CMS;
use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Models\SystemSetting;
use App\Http\Controllers\Controller;

class ContactController extends Controller
{
    use ApiResponse;

    public function getContact(){
        $contactBanner=CMS::query()
                ->select(['id','page_name','section_name','background_image','title','description'])
                ->where("page_name",PageEnum::CONTACT)
                ->where("section_name",SectionEnum::BANNER)
                ->first();
        if(!$contactBanner){
            return $this->error([],'Contact Banner Not Found',404);
        }
        $contact=SystemSetting::query()
                ->select(['id','address','email','phone'])
                ->first();

        $contactContent=CMS::query()
                ->select(['id','page_name','section_name','title','description'])
                ->where("page_name",PageEnum::CONTACT)
                ->where("section_name",SectionEnum::CONTACT_CONTENT)
                ->first();
        if(!$contactContent){
            return $this->error([],'Contact Content Not Found',404);
        }
        if(!$contact){
            return $this->error([],'Contact  Not Found',404);
        }

          $responseData=[
            "contactBanner"=>$contactBanner,
            'contact' =>$contact,
            'contactContent' => $contactContent
        ];

        return $this->success($responseData,"Contact Page Data",200);

    }
}
