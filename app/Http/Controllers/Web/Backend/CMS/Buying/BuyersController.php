<?php

namespace App\Http\Controllers\Web\Backend\CMS\Buying;

use Exception;
use App\Models\CMS;
use App\Models\Buyer;
use App\Models\Buyers;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class BuyersController extends Controller
{
    public function index(Request $request){
        if($request->ajax()){
            $data=Buyer::select(['id','name','speech','image','status'])->get();
            // dd($data);
            return DataTables::of($data)
                   ->addIndexColumn()
                ->addColumn('speech', function ($data) {
                    $speech       = $data->speech;
                    $short_speech = strlen($speech) > 60 ? substr($speech, 0, 60) . '...' : $speech;
                    return '<p>' . $short_speech . '</p>';
                })
                   ->addColumn('image', function ($data) {
                    if ($data->image) {
                        $url = asset($data->image);
                        return '<img src="' . $url . '" alt="image" width="50px" height="50px" style="margin-left:20px;">';
                    } else {
                        return '<span>No Image Available</span>';
                    }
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
                              <a href="' . route('admin.cms.buying.buyer.edit', ['id' => $data->id]) . '" class="text-white btn btn-primary" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="text-white btn btn-danger" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div></div>';
                })
                ->rawColumns(['image','action','name','speech','status'])
                ->make();

        }
       $data=Buyer::select(['id','name','speech','image','status'])->get();

        return view('backend.layouts.cms.buying.buyer.index',compact('data'));
    }

    public function create(){
        return view('backend.layouts.cms.buying.buyer.create');
    }

    public function store(Request $request){
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'name'=> 'required|string',
            'speech'=>'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5000',
        ]);

        if( $validator->fails() ){
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $image_name=null;
        if ($request->hasFile('image')) {
            $image_name = uploadImage($request->file('image'), 'buying/buyer');
        }

        Buyer::create([
            'name'=> $request->name,
            'speech'=> $request->speech,
            'image'=> $image_name,
        ]);

        return to_route('admin.cms.buying.buyer.index')->with('t-success', 'Created successfully');

    }

    public function edit($id){
        $data=Buyer::findOrFail($id);
        // return $data;
        return view('backend.layouts.cms.buying.buyer.edit',compact('data'));
    }

     public function update(Request $request,$id){

        try{
            $validator=Validator::make($request->all(),[
                'name'=> 'required|string',
                'speech'=>'required|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5000',
            ]);

            if ($validator->fails()){
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }
            }


            $data=Buyer::findOrFail($id);
            $image_name=$data->image?? null;
            if ($request->hasFile('image')) {
                    $image_name = uploadImage($request->file('image'), 'buying/buyer');

                if ($data && $data->imag) {
                    $previousImagePath = public_path($data->image);
                    if (file_exists($previousImagePath)) {
                        unlink($previousImagePath);
                    }
                }
            }

            $data->update([
                'name'=> $request->name,
                'speech'=> $request->speech,
                'image'=> $image_name,
            ]);

            return to_route('admin.cms.buying.buyer.index')->with('t-success', 'Updated successfully');
        }catch(Exception $e){
             return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    public function destroy($id){
        $data = Buyer::findOrFail($id);

        if(file_exists($data->image)){
            unlink($data->image);
        }

        $data->delete();

        return response()->json([
            't-success' => true,
            'message'   => 'Deleted successfully.',
        ]);
    }

    public function changStatus($id){
        // return "ok";
         $data = Buyer::findOrFail($id);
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
}
