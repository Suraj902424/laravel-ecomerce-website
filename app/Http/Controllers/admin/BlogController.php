<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    // Blog List dikhane ke liye
    public function index(Request $request) {
        $blogs = Blog::latest();
        
        if (!empty($request->keyword)) {
            $blogs = $blogs->where('title', 'like', '%' . $request->keyword . '%');
        }
        
        $blogs = $blogs->paginate(10);
        return view('admin.blogs.list', compact('blogs'));
    }

    // Create Page dikhane ke liye
    public function create() {
        return view('admin.blogs.create');
    }

    // Blog Save karne ke liye (Simple Form Submit)
    public function store(Request $request) {
        // 1. Validation (Fail hone par Laravel khud wapas page par bhej dega)
        $request->validate([
            'title'  => 'required|max:255',
            'slug'   => 'required|unique:blogs,slug',
            'image'  => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status' => 'required'
        ]);

        try {
            // 2. Blog Object banayein
            $blog = new Blog();
            $blog->title = $request->title;
            $blog->slug = Str::slug($request->slug);
            $blog->short_description = $request->short_description;
            $blog->description = $request->description;
            $blog->meta_title = $request->meta_title;
            $blog->meta_keywords = $request->meta_keywords;
            $blog->meta_description = $request->meta_description;
            $blog->status = $request->status; // 1 for Active, 0 for Block
            $blog->save();

            // 3. Image Upload Logic
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $ext = $file->getClientOriginalExtension();
                $newName = time() . '.' . $ext;
                
                // Directory create karein agar nahi hai
                $path = public_path('uploads/blogs');
                if (!File::exists($path)) {
                    File::makeDirectory($path, 0777, true);
                }

                $file->move($path, $newName);
                
                // DB mein name update karein
                $blog->image = $newName;
                $blog->save();
            }

            // 4. Success Message ke saath Redirect karein
            return redirect()->route('blogs.index')->with('success', 'Blog created successfully!');

        } catch (\Exception $e) {
            // Agar koi technical error aaye toh wapas form par bhejein error message ke saath
            return back()->withInput()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    // Edit Page dikhane ke liye
public function edit($id) {
    $blog = Blog::findOrFail($id); // Agar ID galat hui toh 404 dega
    return view('admin.blogs.edit', compact('blog'));
}

// Blog Update karne ke liye
public function update(Request $request, $id) {
    $blog = Blog::findOrFail($id);

    // 1. Validation
    $request->validate([
        'title'  => 'required|max:255',
        'slug'   => 'required|unique:blogs,slug,'.$blog->id, // Apni ID ko unique check se bahar rakha hai
        'image'  => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        'status' => 'required'
    ]);

    try {
        // 2. Data Update
        $blog->title = $request->title;
        $blog->slug = Str::slug($request->slug);
        $blog->short_description = $request->short_description;
        $blog->description = $request->description;
        $blog->meta_title = $request->meta_title;
        $blog->meta_keywords = $request->meta_keywords;
        $blog->meta_description = $request->meta_description;
        $blog->status = $request->status;

        // 3. Image Update Logic
        if ($request->hasFile('image')) {
            // Purani image delete karein agar exist karti hai
            $oldImagePath = public_path('uploads/blogs/'.$blog->image);
            if (File::exists($oldImagePath) && $blog->image != "") {
                File::delete($oldImagePath);
            }

            $file = $request->file('image');
            $newName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/blogs'), $newName);
            $blog->image = $newName;
        }

        $blog->save();

        return redirect()->route('blogs.index')->with('success', 'Blog updated successfully!');

    } catch (\Exception $e) {
        return back()->withInput()->with('error', 'Update failed: ' . $e->getMessage());
    }
}
}