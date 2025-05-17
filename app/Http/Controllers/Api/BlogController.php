<?php

namespace App\Http\Controllers\Api;

use App\Models\Blog;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BlogController extends Controller
{
    use ApiResponse;
    
    public function getBlogs(Request $request){

        $per_page = $request->per_page ?? 10;
        
        $data = Blog::select('id','author','author_image','title', 'slug', 'image', 'short_description','created_at')->where('status', 'active')->latest()->paginate($per_page);

        // Format created_date for each blog
        $data->each(function ($blog) {
            $blog->created_date = $blog->created_at->format('F d, Y');
        });

        if($data->isEmpty()){
            return $this->error([], 'Blogs not found', 200);
        }

        return $this->success($data, 'Blogs fetch Successful!', 200);

    }

    public function getBlog($slug){
        
        $data = Blog::where('slug', $slug)->first();

        $data->created_date = $data->created_at->format('F d, Y');

        if ($data == null) {
            return $this->error([], 'Blog not found', 200);
        }

        return $this->success($data, 'Blog fetch Successful!', 200);
    }
}
