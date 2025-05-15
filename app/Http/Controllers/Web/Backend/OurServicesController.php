<?php

namespace App\Http\Controllers\Web\Backend;

use App\Models\OurService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class OurServicesController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = OurService::latest()->get();
            if (!empty($request->input('search.value'))) {
                $searchTerm = $request->input('search.value');
                $data->where('title', 'LIKE', "%$searchTerm%");
            }
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('icon', function ($data) {
                    $url = asset($data->icon);
                    if(empty($data->icon)){
                        $url = asset('backend/images/placeholder/image_placeholder.png');
                    }
                    return '<img src="' . $url . '" width="50" height="50" alt="image">';
                })
                ->addColumn('description', function ($data) {
                    $page_content       = $data->description;
                    $short_page_content = strlen($page_content) > 100 ? substr($page_content, 0, 100) . '...' : $page_content;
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
                              <a href="' . route('admin.our_services.edit', ['id' => $data->id]) . '" class="text-white btn btn-primary" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="text-white btn btn-danger" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div></div>';
                })
                ->rawColumns(['action', 'status', 'icon', 'description'])
                ->make(true);
        }
        return view('backend.layouts.our_services.index');
    }

    public function create()
    {
        return view('backend.layouts.our_services.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'icon' => 'required|image|mimes:jpg,jpeg,png,svg|max:5120',
            'description' => 'required',
        ]);
        

        if($request->hasFile('icon')) {
            $image     = $request->file('icon');
            $imageName = uploadImage($image, 'our_services');
        }
        $service = new OurService();
        $service->title = $request->title;
        $service->icon = $imageName;
        $service->description = $request->description;
        $service->save();

        return redirect()->route('admin.our_services.index')->with('t-success', 'Service created successfully.');
    }

    public function edit($id)
    {
        $service = OurService::find($id);
        return view('backend.layouts.our_services.edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'icon' => 'image|mimes:jpg,jpeg,png,svg|max:5120',
            'description' => 'required',
        ]);

        $service = OurService::find($id);
        if($request->hasFile('icon')) {
            if(file_exists($service->icon)){
                unlink($service->icon);
            }
            $image     = $request->file('icon');
            $imageName = uploadImage($image, 'our_services');
        }else{
            $imageName = $service->icon;
        }
        $service->title = $request->title;
        $service->description = $request->description;
        $service->icon = $imageName;
        $service->save();

        return redirect()->route('admin.our_services.index')->with('t-success', 'Service updated successfully.');
    }

     public function status(int $id): JsonResponse {
        $data = OurService::findOrFail($id);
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

        $data = OurService::findOrFail($id);

        if(file_exists($data->icon)){
            unlink($data->icon);
        }
        $data->delete();
        
        return response()->json([
            't-success' => true,
            'message'   => 'Deleted successfully.',
        ]);
    }
}
