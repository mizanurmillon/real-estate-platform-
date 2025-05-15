<?php

namespace App\Http\Controllers\Web\Backend\CMS\MoreGives;

use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class MoreGivesPurposeController extends Controller
{
    public function index(Request $request){

        if($request->ajax()){
            $data=CMS::where("page_name",PageEnum::MORE_GIVES)->where("section_name",SectionEnum::MORE_GIVES_PURPOSE)->latest()->get();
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
                   ->addColumn('section_image1', function ($data) {
                    if ($data->section_image1) {
                        $url = asset($data->section_image1);
                        return '<img src="' . $url . '" alt="image" width="50px" height="50px" style="margin-left:20px;">';
                    } else {
                        return '<span>No Image Available</span>';
                    }
                })
                ->addColumn('action', function ($data) {
                    return '<div class="text-center"><div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                              <a href="' . route('admin.cms.more_gives.purpose.edit', ['id' => $data->id]) . '" class="text-white btn btn-primary" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                            </div></div>';
                })
                ->rawColumns(['section_image1','action','title','description'])
                ->make();
        
        }

        $data=CMS::where("page_name",PageEnum::MORE_GIVES)->where("section_name",SectionEnum::MORE_GIVES_PURPOSE)->latest()->get();
        // dd($data);

        return view("backend.layouts.cms.more_gives.purpose.index",compact("data"));
    }


    public function edit($id){
        $data=CMS::findOrFail($id);
        return view("backend.layouts.cms.more_gives.purpose.edit",compact("data"));
    }

    public function update(Request $request,$id){

        try{
            $validator=Validator::make($request->all(),[
                'title'             => 'nullable|string',
                'description'       => 'nullable|string',
                'section_image1'    => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:3000',
                'section_image2'    => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:3000',
                'section_image3'    => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:3000',
                'section_image4'    => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:3000',
            ]);

            if ($validator->fails()){
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }     
            }


            $data=CMS::findOrFail($id);
            $section_image1_name=$data->section_image1?? null;
            if ($request->hasFile('section_image1')) {
                    $section_image1_name = uploadImage($request->file('section_image1'), 'home/choose');

                if ($data && $data->section_image1) {
                    $previousImagePath = public_path($data->section_image1);
                    if (file_exists($previousImagePath)) {
                        unlink($previousImagePath);
                    }
                }            
            }

             $section_image2_name=$data->section_image2 ?? null;
            if ($request->hasFile('section_image2')) {
                    $section_image2_name = uploadImage($request->file('section_image2'), 'home/choose');

                if ($data && $data->section_image2) {
                    $previousImagePath = public_path($data->section_image2);
                    if (file_exists($previousImagePath)) {
                        unlink($previousImagePath);
                    }
                }            
            }

            $section_image3_name=$data->section_image3?? null;
            if ($request->hasFile('section_image3')) {
                    $section_image3_name = uploadImage($request->file('section_image3'), 'home/choose');

                if ($data && $data->section_image3) {
                    $previousImagePath = public_path($data->section_image3);
                    if (file_exists($previousImagePath)) {
                        unlink($previousImagePath);
                    }
                }            
            }


            $section_image4_name=$data->section_image4?? null;
            if ($request->hasFile('section_image4')) {
                    $section_image4_name = uploadImage($request->file('section_image4'), 'home/choose');

                if ($data && $data->section_image4) {
                    $previousImagePath = public_path($data->section_image4);
                    if (file_exists($previousImagePath)) {
                        unlink($previousImagePath);
                    }
                }            
            }
            
            $data->update([
                "title"=>$request->title,
                "description"=>$request->description,
                "section_image1"=>$section_image1_name,
                "section_image2"=>$section_image2_name,
                "section_image3"=>$section_image3_name,
                "section_image4"=>$section_image4_name,
            ]);

            return to_route('admin.cms.more_gives.purpose.index')->with('t-success', 'Updated successfully');
        }catch(Exception $e){
             return redirect()->back()->with('t-error', $e->getMessage());
        }
        


    }
}
