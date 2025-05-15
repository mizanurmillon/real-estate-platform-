<?php

namespace App\Http\Controllers\Web\Backend;

use App\Models\OurTeam;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class OurTeamController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = OurTeam::latest()->get();
            if (!empty($request->input('search.value'))) {
                $searchTerm = $request->input('search.value');
                $data->where('name', 'LIKE', "%$searchTerm%");
            }
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('image', function ($data) {
                    $url = asset($data->image);
                    if(empty($data->image)){
                        $url = asset('backend/images/placeholder/image_placeholder.png');
                    }
                    return '<img src="' . $url . '" width="50" height="50" class="rounded-circle" alt="image">';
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
                              <a href="' . route('admin.our_teams.edit', ['id' => $data->id]) . '" class="text-white btn btn-primary" title="Edit">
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
        return view('backend.layouts.our_team.index');
    }

    public function create()
    {
        return view('backend.layouts.our_team.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'email' => 'required|email|unique:our_teams,email',
            'phone' => 'required|string|max:20',
            'image' => 'required|image|mimes:jpg,jpeg,png,svg|max:5120',
            'bio' => 'required|string',
            'address' => 'required|string|max:255',
        ]);

        if($request->hasFile('image')) {
            $image     = $request->file('image');
            $imageName = uploadImage($image, 'our_team');
        }

        OurTeam::create([
            'name' => $request->name,
            'designation' => $request->designation,
            'email' => $request->email,
            'phone' => $request->phone,
            'image' => $imageName,
            'bio' => $request->bio,
            'address' => $request->address,
        ]);

        return redirect()->route('admin.our_teams.index')->with('t-success', 'Team member successfully added.');
    }

    public function edit($id)
    {
        $our_team = OurTeam::find($id);
        return view('backend.layouts.our_team.edit', compact('our_team'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'email' => 'required|email|unique:our_teams,email,' . $id,
            'phone' => 'required|string|max:20',
            'image' => 'image|mimes:jpg,jpeg,png,svg|max:5120',
            'bio' => 'required|string',
            'address' => 'required|string|max:255',
        ]);

        $team = OurTeam::find($id);

        if($request->hasFile('image')) {
            if(file_exists($team->image)){
                unlink($team->image);
            }
            $image     = $request->file('image');
            $imageName = uploadImage($image, 'our_team');
        }else{
            $imageName = $team->image;
        }

        $team->name = $request->name;
        $team->designation = $request->designation;
        $team->email = $request->email;
        $team->phone = $request->phone;
        $team->bio = $request->bio;
        $team->address = $request->address;
        $team->image = $imageName;
        $team->save();

        return redirect()->route('admin.our_teams.index')->with('t-success', 'Team member successfully updated.');
    }

     public function status(int $id): JsonResponse {
        $data = OurTeam::findOrFail($id);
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

        $data = OurTeam::findOrFail($id);

        if(file_exists($data->image)){
            unlink($data->image);
        }

        $data->delete();
        
        return response()->json([
            't-success' => true,
            'message'   => 'Deleted successfully.',
        ]);
    }

        
}
