<?php

namespace App\Http\Controllers\Web\Backend\Seller;

use App\Models\Seller;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;

class SellerController extends Controller
{
    public function index(Request $request){
        if($request->ajax()){
            $data=Seller::select(['id','full_name','email','phone','message'])->get();
            // dd($data);
            return DataTables::of($data)
                   ->addIndexColumn()

                ->addColumn('action', function ($data) {
                    return '<div class="text-center"><div class="btn-group btn-group-sm" role="group" aria-label="Basic example">

                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="text-white btn btn-danger" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div></div>';
                })
                ->rawColumns(['action'])
                ->make();

        }
       $data=Seller::select(['id','full_name','email','phone','message'])->get();
        // dd($data);
        return view('backend.layouts.seller.index',compact('data'));
    }

   public function destroy($id){
        $data = Seller::findOrFail($id);
        // dd($data);
        $data->delete();

        return response()->json([
            't-success' => true,
            'message'   => 'Deleted successfully.',
        ]);
    }
}
