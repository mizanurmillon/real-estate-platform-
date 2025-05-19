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

    public function getBlog(){
        $BlogBanner=CMS::query()
                ->select(['id','page_name','section_name','background_image','title','description'])
                ->where("page_name",PageEnum::BLOG)
                ->where("section_name",SectionEnum::BANNER)
                ->first();
        if(!$BlogBanner){
            return $this->error([],'Blog Banner Not Found',404);
        }

        $responseData=[
            "BlogBanner"=>$BlogBanner,
        ];

        return $this->success($responseData,"Blog Page Data",200);

    }
}
