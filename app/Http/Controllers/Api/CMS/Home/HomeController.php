<?php

namespace App\Http\Controllers\Api\CMS\Home;

use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use App\Models\Faq;
use App\Models\Testimonial;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    use ApiResponse;


    public function getHome(){
        $homeBanner=CMS::query()
                ->select(['id','page_name','section_name','background_image','title','description'])
                ->where("page_name",PageEnum::HOME)
                ->where("section_name",SectionEnum::BANNER)
                ->first();

        if(!$homeBanner){
            return $this->error([],'Home Banner Not Found',404);
        }
        $homeChoose=CMS::query()
                ->select(['id','page_name','section_name','title','description','sub_description','section_image1','section_image2','section_image3','section_image4','button_link','button_text'])
                ->where("page_name",PageEnum::HOME)
                ->where("section_name",SectionEnum::HOME_CHOOSE)
                ->first();
        if(!$homeChoose){
            return $this->error([],'Home Choose Not Found',404);
        }

        $homeTestimonial=Testimonial::query()
                        ->select(['id','name','speech','rating','image','status'])
                        ->get();
        if($homeTestimonial->isEmpty()){
            return $this->error([],'Home Testimonial Not Found',404);
        }

        $faqs=Faq::query()
                    ->select(['id','question','answer','status'])
                    ->get();
        if($faqs->isEmpty()){
            return $this->error([],'Home Faq Not Found',404);
        }
        $responseData=[
            "home_banner"=>$homeBanner,
            "home_choose"=>$homeChoose,
            'testimonials'=>$homeTestimonial,
            'faqs'=>$faqs,
        ];

        return $this->success($responseData,"Home Data",200);
    }




}
