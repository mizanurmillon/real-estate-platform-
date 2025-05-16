<?php

namespace App\Http\Controllers\Web\Backend\CMS\Join;

use App\Models\CMS;
use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class JoinChooseController extends Controller
{
    public function index(){
        $data=CMS::where("page_name",PageEnum::JOIN)->where("section_name",SectionEnum::JOIN_CHOOSE)->latest()->first();

        return view("backend.layouts.cms.join.choose.index",compact("data"));
    }

    public function update(Request $request){
       try{
                 $validator=Validator::make($request->all(), [
                    "title"=> "nullable|string",
                    'description'=>"nullable|string",
                    "image_url"=>"nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:3000",
                ]);

                if ($validator->fails()){
                    if ($validator->fails()) {
                        return redirect()->back()->withErrors($validator)->withInput();
                    }     
                }
                $data=CMS::where("page_name",PageEnum::JOIN)->where("section_name",SectionEnum::JOIN_CHOOSE)->latest()->first();
                $image_url_name=$data->image_url?? null;
                    if ($request->hasFile('image_url')) {
                            $image_url_name = uploadImage($request->file('image_url'), 'join/choose');

                        if ($data && $data->image_url) {
                            $previousImagePath = public_path($data->image_url);
                            if (file_exists($previousImagePath)) {
                                unlink($previousImagePath);
                            }
                        }            
                    }

                CMS::updateOrCreate(
                        [
                            "page_name"=>PageEnum::JOIN,
                            "section_name"=>SectionEnum::JOIN_CHOOSE
                        ],
                        [
                            "title"=> $request->title,
                            "description"=> $request->description,
                            "image_url"=> $image_url_name,
                            "button_text"=>$request->button_text,
                            "button_link"=>$request->button_link
                        ]
                    );

                return to_route('admin.cms.join.choose.index')->with('t-success', 'Updated successfully');
       }catch(\Exception $e){
            return redirect()->back()->with('t-error', $e->getMessage());
       }

    }
}
