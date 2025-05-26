<?php

namespace App\Http\Controllers\Web\Backend\Contact;

use App\Models\Contact;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;

class ContactController extends Controller
{
      public function index(Request $request){
        if($request->ajax()){
            $data=Contact::select(['id','first_name','last_name','email','address','message'])->get();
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
                ->rawColumns(['image','action','name','speech','status'])
                ->make();

        }
       $data=Contact::select(['id','first_name','last_name','email','address','message'])->get();

        return view('backend.layouts.contact.index',compact('data'));
    }

   public function destroy($id){
        $data = Contact::findOrFail($id);
        // dd($data);
        $data->delete();

        return response()->json([
            't-success' => true,
            'message'   => 'Deleted successfully.',
        ]);
    }

}
