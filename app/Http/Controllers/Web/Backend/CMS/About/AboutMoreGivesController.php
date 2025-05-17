<?php

namespace App\Http\Controllers\Web\Backend\CMS\About;

use Exception;
use App\Models\CMS;
use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class AboutMoreGivesController extends Controller
{

    public function index(){
        $data=CMS::where('section_name',SectionEnum::ABOUT_MORE_GIVES)->where("page_name",PageEnum::ABOUT)->first();
        // dd($data);
        return view('backend.layouts.cms.about.more_gives.index',compact("data"));
    }

    public function content(Request $request){
        // dd($request->all());
        try{
            $validator=Validator::make($request->all(), [
                'title'=> 'nullable|string|max:255',
                'description'=> 'nullable|string',
                'sub_description'=> 'nullable|string',
                'sub_title'=>'nullable|string',
                "image_url"=>"nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:3000",
            ]);

            if ($validator->fails()){
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }
            }


            $data=CMS::where('section_name',SectionEnum::ABOUT_MORE_GIVES)->where("page_name",PageEnum::ABOUT)->first();
            $image_url_name=$data->image_url?? null;
            if ($request->hasFile('image_url')) {
                $image_url_name = uploadImage($request->file('image_url'), 'united_real_state/leader');

                if ($data && $data->image_url) {
                    $previousImagePath = public_path($data->image_url);
                    if (file_exists($previousImagePath)) {
                        unlink($previousImagePath);
                    }
                }
            }
            CMS::updateOrCreate(
                ['page_name'=> PageEnum::ABOUT,'section_name'=>SectionEnum::ABOUT_MORE_GIVES],
                [
                    'page_name'=>PageEnum::ABOUT,
                    'section_name'=>SectionEnum::ABOUT_MORE_GIVES,
                    'title'=> $request->title,
                    'description'=> $request->description,
                    'image_url'=>$image_url_name,
                    'sub_title'=>$request->sub_title,
                    "sub_description"=>$request->sub_description
                ]
                );

            return redirect()->back()->with('t-success', 'Updated successfully');

        }catch(Exception $e){
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }
}
