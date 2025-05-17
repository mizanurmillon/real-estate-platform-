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

        
        $data=CMS::where("page_name",PageEnum::MORE_GIVES)->where("section_name",SectionEnum::MORE_GIVES_PURPOSE)->latest()->first();
        // dd($data);

        return view("backend.layouts.cms.more_gives.purpose.index",compact("data"));
    }


    public function edit($id){
        $data=CMS::findOrFail($id);
        return view("backend.layouts.cms.more_gives.purpose.edit",compact("data"));
    }

    public function update(Request $request){

        try{
            $validator=Validator::make($request->all(),[
                'title'             => 'nullable|string',
                'description'       => 'nullable|string',
                'section_image1'    => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:3000',
                'section_image2'    => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:3000',
                'section_image3'    => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:3000',
                'section_image4'    => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:3000',
                "button_text"       => 'nullable|string',
                "button_link"       => 'nullable|string'
            ]);

            if ($validator->fails()){
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }     
            }


            $data=CMS::where("page_name",PageEnum::MORE_GIVES)->where("section_name",SectionEnum::MORE_GIVES_PURPOSE)->latest()->first() ;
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
                "button_text"=>$request->button_text,
                "button_link"=>$request->button_link,
            ]);

            return to_route('admin.cms.more_gives.purpose.index')->with('t-success', 'Updated successfully');
        }catch(Exception $e){
             return redirect()->back()->with('t-error', $e->getMessage());
        }
        


    }
}
