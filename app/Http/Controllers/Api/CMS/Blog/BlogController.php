<?php

namespace App\Http\Controllers\Api\CMS\Blog;

use App\Models\CMS;
use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BlogController extends Controller
{
        use ApiResponse;
    
    public function blog_banner(){
        $data=CMS::where("page_name",PageEnum::BLOG)->where("section_name",SectionEnum::BLOG_BANNER)->first();
        
        if(!$data){
            return $this->error([],"Data Not Found",404);
        }

        return $this->success($data,"Blog Banner",200);

    }
}
