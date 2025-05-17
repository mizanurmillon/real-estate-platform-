<?php

namespace App\Http\Controllers\Web\Backend;

use App\Models\City;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class CityController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = City::latest()->get();
            if (!empty($request->input('search.value'))) {
                $searchTerm = $request->input('search.value');
                $data->where('city_name', 'LIKE', "%$searchTerm%");
            }
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('country_name', function ($data) {
                    return $data->country->country_name ?? '';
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
                              <a href="' . route('admin.cities.edit', ['id' => $data->id]) . '" class="text-white btn btn-primary" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="text-white btn btn-danger" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div></div>';
                })
                ->rawColumns(['action', 'status','country_name'])
                ->make(true);
        }

        $countries = Country::get();
        return view('backend.layouts.city.index', compact('countries'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'city_name' => 'required|string|max:255',
            'country_id' => 'required|exists:countries,id',
        ]);
       
        City::create([
            'country_id' => $request->country_id,
            'city_name' => $request->city_name,
        ]);

        return redirect()->route('admin.cities.index')->with('t-success', 'City created successfully');
       
    }

    public function edit($id)
    {
        $city = City::find($id);
        $countries = Country::get();
        return view('backend.layouts.city.edit', compact('city', 'countries'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'city_name' => 'required|string|max:255',
            'country_id' => 'required|exists:countries,id',
        ]);
        $city = City::find($id);
        $city->update([
            'country_id' => $request->country_id,
            'city_name' => $request->city_name,
        ]);
        return redirect()->route('admin.cities.index')->with('t-success', 'City updated successfully');
    }

    public function status(int $id): JsonResponse {
        $data = City::findOrFail($id);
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

        $data = City::findOrFail($id);

        $data->delete();
        
        return response()->json([
            't-success' => true,
            'message'   => 'Deleted successfully.',
        ]);
    }


}
