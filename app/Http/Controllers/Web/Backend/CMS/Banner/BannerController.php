<?php

namespace App\Http\Controllers\Web\Backend\CMS\Banner;

use Exception;
use App\Models\CMS;
use App\Enums\SectionEnum;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class BannerController extends Controller
{
    public function index(Request $request){
        // $data=CMS::select(['id','title','background_image','description','status'])->where('section_name',SectionEnum::BANNER)->get();
        // return $data;
        if($request->ajax()){
            $data=CMS::select(['id','title','page_name','section_name','background_image','description','status'])->where('section_name',SectionEnum::BANNER)->get();
            // dd($data);
            return DataTables::of($data)
                   ->addIndexColumn()
                   ->addColumn('title', function ($data) {
                    $page_content       = $data->title;
                    $short_page_content = strlen($page_content) > 60 ? substr($page_content, 0, 60) . '...' : $page_content;
                    return '<p>' . $short_page_content . '</p>';
                })
                ->addColumn('description', function ($data) {
                    $page_content       = $data->description;
                    $short_page_content = strlen($page_content) > 60 ? substr($page_content, 0, 60) . '...' : $page_content;
                    return '<p>' . $short_page_content . '</p>';
                })
                   ->addColumn('background_image', function ($data) {
                    if ($data->background_image) {
                        $url = asset($data->background_image);
                        return '<img src="' . $url . '" alt="image" width="50px" height="50px" style="margin-left:20px;">';
                    } else {
                        return '<span>No Image Available</span>';
                    }
                })
                ->addColumn('action', function ($data) {
                    return '<div class="text-center"><div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                              <a href="' . route('admin.cms.banner.edit', ['id' => $data->id]) . '" class="text-white btn btn-primary" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                            </div></div>';
                })
                ->rawColumns(['background_image','action','title','description'])
                ->make();
        
        }
        $data=CMS::select(['id','title','background_image','description','status'])->where('section_name',SectionEnum::BANNER)->get();

        return view('backend.layouts.cms.banner.index',compact('data'));
    }
    

    public function edit($id){
        $data=CMS::select(['id','title','background_image','description','status','page_name'])->findOrFail($id);
        // return $data;
        return view('backend.layouts.cms.banner.edit',compact('data'));
    }

     public function update(Request $request,$id){

        try{
            $validator=Validator::make($request->all(),[
                'title'                         => 'nullable|string|max:255',
                'description'                   => 'nullable|string',
                'background_image'              => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5000',
            ]);

            if ($validator->fails()){
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }     
            }


            $data=CMS::findOrFail($id);
            $background_image_name=$data->background_image?? null;
            if ($request->hasFile('background_image')) {
                    $background_image_name = uploadImage($request->file('background_image'), '/banner');

                if ($data && $data->background_image) {
                    $previousImagePath = public_path($data->background_image);
                    if (file_exists($previousImagePath)) {
                        unlink($previousImagePath);
                    }
                }            
            }
            
            $data->update([
                "title"=>$request->title,
                "description"=>$request->description,
                "background_image"=>$background_image_name
            ]);

            return to_route('admin.cms.banner.index')->with('t-success', 'Updated successfully');
        }catch(Exception $e){
             return redirect()->back()->with('t-error', $e->getMessage());
        }
        


    }
}
