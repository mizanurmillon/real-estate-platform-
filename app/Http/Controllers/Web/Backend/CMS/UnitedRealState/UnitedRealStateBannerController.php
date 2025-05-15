<?php

namespace App\Http\Controllers\Web\Backend\CMS\UnitedRealState;

use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class UnitedRealStateBannerController extends Controller
{
    public function index(Request $request){

        if($request->ajax()){
            $data=CMS::where("page_name",PageEnum::UNITED_REAL_STATE)->where("section_name",SectionEnum::UNITED_REAL_STATE_BANNER)->latest()->get();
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
                              <a href="' . route('admin.cms.united_real_state.banner.edit', ['id' => $data->id]) . '" class="text-white btn btn-primary" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                            </div></div>';
                })
                ->rawColumns(['background_image','action','title','description'])
                ->make();
        
        }

        $data=CMS::where("page_name",PageEnum::UNITED_REAL_STATE)->where("section_name",SectionEnum::UNITED_REAL_STATE_BANNER)->latest()->get();
        // dd($data);
        return view("backend.layouts.cms.united_real_state.banner.index",compact("data"));
    }


    public function edit($id){
        $data=CMS::findOrFail($id);
        return view("backend.layouts.cms.united_real_state.banner.edit",compact("data"));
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
                    $background_image_name = uploadImage($request->file('background_image'), 'united_real_state/banner');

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

            return to_route('admin.cms.united_real_state.banner.index')->with('t-success', 'Updated successfully');
        }catch(Exception $e){
             return redirect()->back()->with('t-error', $e->getMessage());
        }
        


    }
}
