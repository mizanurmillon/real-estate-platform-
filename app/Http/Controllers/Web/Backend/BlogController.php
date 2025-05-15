<?php

namespace App\Http\Controllers\Web\Backend;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Blog::latest()->get();
            if (!empty($request->input('search.value'))) {
                $searchTerm = $request->input('search.value');
                $data->where('title', 'LIKE', "%$searchTerm%");
            }
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('author_image', function ($data) {
                    $url = asset($data->author_image);
                    if(empty($data->author_image)){
                        $url = asset('backend/images/profile.jpeg');
                    }
                    return '<img src="' . $url . '" width="50" height="50" class="rounded-circle" alt="image">';
                })
                ->addColumn('image', function ($data) {
                    $url = asset($data->image);
                    if(empty($data->image)){
                        $url = asset('backend/images/placeholder/image_placeholder.png');
                    }
                    return '<img src="' . $url . '" width="50" height="50" alt="image">';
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
                              <a href="' . route('admin.blogs.edit', ['id' => $data->id]) . '" class="text-white btn btn-primary" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="text-white btn btn-danger" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div></div>';
                })
                ->rawColumns(['action', 'status', 'author_image', 'image', 'description'])
                ->make(true);
        }
        return view('backend.layouts.blog.index');
    }

    public function create()
    {
        return view('backend.layouts.blog.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'author_name' => 'required|string|max:255',
            'author_image' => 'required|image|mimes:jpg,jpeg,png,svg|max:5120',
            'title' => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,svg|max:5120',
            'short_description' => 'required|string|max:1500',
            'description' => 'required|string'
        ]);

        if($request->hasFile('author_image')) {
            $authorImage     = $request->file('author_image');
            $authorImageName = uploadImage($authorImage, 'blog/author');
        }

        if($request->hasFile('image')) {
            $image     = $request->file('image');
            $imageName = uploadImage($image, 'blog');
        }

        $blog = new Blog();
        $blog->author = $request->author_name;
        $blog->author_image = $authorImageName;
        $blog->title = $request->title;
        $blog->slug = generateUniqueSlug($request->title, 'blogs', 'slug');
        $blog->image = $imageName;
        $blog->short_description = $request->short_description;
        $blog->description = $request->description;
        $blog->save();
        return redirect()->route('admin.blogs.index')->with('t-success', 'Blog Added Successfully');
    }

    public function edit($id)
    {
        $blog = Blog::find($id);
        return view('backend.layouts.blog.edit', compact('blog'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'author_name' => 'required|string|max:255',
            'title' => 'required|string',
            'short_description' => 'required|string|max:1500',
            'description' => 'required|string',
            'author_image' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:5120',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:5120',
        ]);

        $blog = Blog::find($id);

        if($request->hasFile('author_image')) {
            if(file_exists($blog->author_image)){
                unlink($blog->author_image);
            }
            $authorImage     = $request->file('author_image');
            $authorImageName = uploadImage($authorImage, 'blog/author');
           
        }else{
            $authorImageName = $blog->author_image;
        }

        if($request->hasFile('image')) {
            if(file_exists($blog->image)){
                unlink($blog->image);
            }
            $image     = $request->file('image');
            $imageName = uploadImage($image, 'blog');
        }else{
            $imageName = $blog->image;
        }

        $blog->author = $request->author_name;
        $blog->author_image = $authorImageName;
        $blog->title = $request->title;
        $blog->slug = generateUniqueSlug($request->title, 'blogs', 'slug');
        $blog->image = $imageName;
        $blog->short_description = $request->short_description;
        $blog->description = $request->description;
        $blog->save();
        return redirect()->route('admin.blogs.index')->with('t-success', 'Blog Updated Successfully');
    }

    public function status(int $id): JsonResponse {
        $data = Blog::findOrFail($id);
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

        $data = Blog::findOrFail($id);

        if(file_exists($data->image)){
            unlink($data->image);
        }

        if(file_exists($data->author_image)){
            unlink($data->author_image);
        }

        $data->delete();
        
        return response()->json([
            't-success' => true,
            'message'   => 'Deleted successfully.',
        ]);
    }
}
