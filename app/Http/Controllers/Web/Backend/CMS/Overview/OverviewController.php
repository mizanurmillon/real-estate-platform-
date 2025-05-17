<?php

namespace App\Http\Controllers\Web\Backend\CMS\Overview;

use Exception;
use App\Models\CMS;
use App\Enums\SectionEnum;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class OverviewController extends Controller
{
    public function index(Request $request){
        // $data=CMS::select(['id','title','image_url','description','status','page_name'])->where('section_name',SectionEnum::OVERVIEW)->get();
        // return $data;
        if($request->ajax()){
            $data=CMS::select(['id','title','page_name','section_name','image_url','description','status'])->where('section_name',SectionEnum::OVERVIEW)->get();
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
                   ->addColumn('image_url', function ($data) {
                    if ($data->image_url) {
                        $url = asset($data->image_url);
                        return '<img src="' . $url . '" alt="image" width="50px" height="50px" style="margin-left:20px;">';
                    } else {
                        return '<span>No Image Available</span>';
                    }
                })
                ->addColumn('action', function ($data) {
                    return '<div class="text-center"><div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                              <a href="' . route('admin.cms.overview.edit', ['id' => $data->id]) . '" class="text-white btn btn-primary" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                            </div></div>';
                })
                ->rawColumns(['image_url','action','title','description'])
                ->make();
        
        }
        $data=CMS::select(['id','title','image_url','description','status'])->where('section_name',SectionEnum::OVERVIEW)->get();

        return view('backend.layouts.cms.overview.index',compact('data'));
    }
    

    public function edit($id){
        $data=CMS::select(['id','title','image_url','description','status','page_name'])->findOrFail($id);
        // return $data;
        return view('backend.layouts.cms.overview.edit',compact('data'));
    }

     public function update(Request $request,$id){

        try{
            $validator=Validator::make($request->all(),[
                'title'                         => 'nullable|string|max:255',
                'description'                   => 'nullable|string',
                'image_url'              => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5000',
            ]);

            if ($validator->fails()){
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }     
            }


            $data=CMS::findOrFail($id);
            $image_url_name=$data->image_url?? null;
            if ($request->hasFile('image_url')) {
                    $image_url_name = uploadImage($request->file('image_url'), 'overview');

                if ($data && $data->image_url) {
                    $previousImagePath = public_path($data->image_url);
                    if (file_exists($previousImagePath)) {
                        unlink($previousImagePath);
                    }
                }            
            }

 


            
            $data->update([
                "title"=>$request->title,
                "description"=>$request->description,
                "image_url"=>$image_url_name
            ]);

            return to_route('admin.cms.overview.index')->with('t-success', 'Updated successfully');
        }catch(Exception $e){
             return redirect()->back()->with('t-error', $e->getMessage());
        }
        


    }
}
