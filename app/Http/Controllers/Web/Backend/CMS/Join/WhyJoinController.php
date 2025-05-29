<?php

namespace App\Http\Controllers\Web\Backend\CMS\Join;

use App\Enums\PageEnum;
use Exception;
use App\Models\CMS;
use App\Enums\SectionEnum;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class WhyJoinController extends Controller
{
    public function index(Request $request){

        if($request->ajax()){
            $data=CMS::select(['id','title','description','image_url','status'])->where('section_name',SectionEnum::JOINS_WHY)->where("page_name",PageEnum::JOIN)->get();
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
                ->addColumn('status', function ($data) {
                    $status = ' <div class="form-check form-switch">';
                    $status .= ' <input onclick="showStatusChangeAlert(' . $data->id . ')" type="checkbox" class="form-check-input" id="customSwitch' . $data->id . '" getAreaid="' . $data->id . '" name="status"';
                    if ($data->status == "active") {
                        $status .= "checked";
                    }
                    $status .= '><label for="customSwitch' . $data->id . '" class="form-check-label" for="customSwitch"></label></div>';

                    return $status;
                })
                ->addColumn('action', function ($data) {
                    return '<div class="text-center"><div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                              <a href="' . route('admin.cms.join.why.edit', ['id' => $data->id]) . '" class="text-white btn btn-primary" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="text-white btn btn-danger" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div></div>';
                })
                ->rawColumns(['action','title','description','status'])
                ->make();

        }
        $data=CMS::select(['id','title','sub_title','description','image_url','status'])->where('section_name',SectionEnum::JOIN_WHY)->where("page_name",PageEnum::JOIN)->first();

        // dd($data);

        return view('backend.layouts.cms.join.why.index',compact('data'));
    }

    public function create(){
        return view('backend.layouts.cms.join.why.create');
    }

    public function store(Request $request){
        $validator = Validator::make($request->all(), [
            'title'=> 'nullable|string',
            'description'=>'nullable|string',
            'image_url'=>"nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:3000",
        ]);

        if( $validator->fails() ){
            return redirect()->back()->withErrors($validator)->withInput();
        }


        // $image_url_name =  null;
            if ($request->hasFile('image_url')) {
                $image_url_name = uploadImage($request->file('image_url'), 'join/mission');
            }


        CMS::create([
            "page_name"=>PageEnum::JOIN,
            "section_name"=>SectionEnum::JOINS_WHY,
            'title'=> $request->title,
            'description'=> $request->description,
            'image_url'=> $image_url_name
        ]);

        return to_route('admin.cms.join.why.index')->with('t-success', 'Created successfully');

    }

    public function edit($id){
        $data=CMS::select(['id','title','image_url','description','status'])->findOrFail($id);
        // return $data;
        return view('backend.layouts.cms.join.why.edit',compact('data'));
    }

     public function update(Request $request,$id){

        try{
            $validator=Validator::make($request->all(),[
                'title'                         => 'nullable|string|max:255',
                'description'                   => 'nullable|string',
                'image_url'=>"nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:3000",
            ]);

            if ($validator->fails()){
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }
            }


            $data=CMS::findOrFail($id);

            $image_url_name=$data->image_url?? null;
            if ($request->hasFile('image_url')) {
                $image_url_name = uploadImage($request->file('image_url'), 'join/mission');

                if ($data && $data->image_url) {
                    $previousImagePath = public_path($data->image_url);
                    if (file_exists($previousImagePath)) {
                        unlink($previousImagePath);
                    }
                }
            }

            $data->update([
                "page_name"=>PageEnum::JOIN,
                "section_name"=>SectionEnum::JOINS_WHY,
                "title"=>$request->title,
                "description"=>$request->description,
                "image_url"=>$image_url_name
            ]);

            return to_route('admin.cms.join.why.index')->with('t-success', 'Updated successfully');
        }catch(Exception $e){
             return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    public function destroy($id){
        $data = CMS::findOrFail($id);


        $data->delete();

        return response()->json([
            't-success' => true,
            'message'   => 'Deleted successfully.',
        ]);
    }

    public function changStatus($id){
        // return "ok";
         $data = CMS::findOrFail($id);
        if ($data->status == 'inactive') {
            $data->status = 'active';
            $data->save();

            return response()->json([
                'success' => true,
                'message' => 'Published Successfully.',
                'data'    => $data,
            ]);
        } else {
            $data->status = 'inactive';
            $data->save();

            return response()->json([
                'success' => false,
                'message' => 'Unpublished Successfully.',
                'data'    => $data,
            ]);
        }
    }

    public function content(Request $request){
        try{
            $validator=Validator::make($request->all(), [
                'title'=> 'nullable|string|max:255',
                'sub_title'=> 'nullable|string|max:255',
                'description'=> 'nullable|string',
                "image_url"=>"nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:3000",
            ]);

            if ($validator->fails()){
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }
            }

            $data=CMS::where("page_name",PageEnum::JOIN)->where("section_name",SectionEnum::JOIN_WHY)->latest()->first();
            $image_url_name=$data->image_url?? null;
            if ($request->hasFile('image_url')) {
                $image_url_name = uploadImage($request->file('image_url'), 'join/mission');

                if ($data && $data->image_url) {
                    $previousImagePath = public_path($data->image_url);
                    if (file_exists($previousImagePath)) {
                        unlink($previousImagePath);
                    }
                }
            }


            CMS::updateOrCreate(
                ['page_name'=> PageEnum::JOIN,'section_name'=>SectionEnum::JOIN_WHY],
                [
                    'page_name'=>PageEnum::JOIN,
                    'section_name'=>SectionEnum::JOIN_WHY,
                    'title'=> $request->title,
                    'sub_title'=> $request->sub_title,
                    'description'=> $request->description,
                    'image_url'=> $image_url_name
                ]
                );

            return redirect()->back()->with('t-success', 'Updated successfully');

        }catch(Exception $e){
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }
}
