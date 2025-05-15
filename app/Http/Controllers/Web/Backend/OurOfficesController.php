<?php

namespace App\Http\Controllers\Web\Backend;

use App\Models\Country;
use App\Models\OurOffice;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Models\City;
use PHPUnit\Framework\Constraint\Count;
use Yajra\DataTables\Facades\DataTables;

class OurOfficesController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = OurOffice::latest()->get();
            if (!empty($request->input('search.value'))) {
                $searchTerm = $request->input('search.value');
                $data->where('title', 'LIKE', "%$searchTerm%");
            }
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('image', function ($data) {
                    $url = asset($data->image);
                    if(empty($data->image)){
                        $url = asset('backend/images/placeholder/image_placeholder.png');
                    }
                    return '<img src="' . $url . '" width="50" height="50" alt="image">';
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
                              <a href="' . route('admin.our_offices.edit', ['id' => $data->id]) . '" class="text-white btn btn-primary" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="text-white btn btn-danger" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div></div>';
                })
                ->rawColumns(['action', 'status', 'image'])
                ->make(true);
        }
        return view('backend.layouts.our_offices.index');
    }

    public function create() {
        $countries = Country::all();
        return view('backend.layouts.our_offices.create', compact('countries'));
    }

    public function store(Request $request) {

        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'email' => 'required|email|unique:our_offices,email',
            'phone' => 'required|string|max:20',
            'description' => 'required|string|max:3000',
            'image' => 'required|image|mimes:jpg,jpeg,png,svg|max:5120',
            'country_id' => 'required|exists:countries,id',
            'city_id' => 'required|exists:cities,id',
        ]);

        if($request->hasFile('image')) {
            $image     = $request->file('image');
            $imageName = uploadImage($image, 'our_office');
        }

        OurOffice::create([
            'country_id' => $request->country_id,
            'city_id' => $request->city_id,
            'name' => $request->name,
            'address' => $request->address,
            'email' => $request->email,
            'phone' => $request->phone,
            'description' => $request->description,
            'image' => $imageName ?? null
        ]);

        return redirect()->route('admin.our_offices.index')->with('t-success', 'Office successfully added.');
    }

    public function edit($id) {
        $countries = Country::all();
        $cities = City::all();
        $office = OurOffice::find($id);
        return view('backend.layouts.our_offices.edit', compact('office', 'countries', 'cities'));
    }


    public function update(Request $request, $id) {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'email' => 'required|email|unique:our_offices,email,' . $id,
            'phone' => 'required|string|max:20',
            'description' => 'required|string|max:3000',
            'image' => 'image|mimes:jpg,jpeg,png,svg|max:5120',
            'country_id' => 'required|exists:countries,id',
            'city_id' => 'required|exists:cities,id',
        ]);

        $data = OurOffice::find($id);

        if($request->hasFile('image')) {
            if(file_exists($data->image)){
                unlink($data->image);
            }
            $image     = $request->file('image');
            $imageName = uploadImage($image, 'our_office');
        }else{
            $imageName = $data->image;
        }

        $data->update([
            'country_id' => $request->country_id,
            'city_id' => $request->city_id,
            'name' => $request->name,
            'address' => $request->address,
            'email' => $request->email,
            'phone' => $request->phone,
            'description' => $request->description,
            'image' => $imageName
        ]);

        return redirect()->route('admin.our_offices.index')->with('t-success', 'Office successfully updated.');
    }

    public function status(int $id): JsonResponse {
        $data = OurOffice::findOrFail($id);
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

    public function destroy(int $id): JsonResponse {

        $data = OurOffice::findOrFail($id);

        if(file_exists($data->image)){
            unlink($data->image);
        }
        
        $data->delete();
        
        return response()->json([
            't-success' => true,
            'message'   => 'Deleted successfully.',
        ]);
    }

    public function get_cities($id) 
    {
        $data = City::where('country_id', $id)->get();
        return response()->json($data);
    }

}
