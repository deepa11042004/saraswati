<?php

namespace Modules\AdminPanel\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::latest()->paginate(12);
        return view('adminpanel::gallery.index', compact('galleries'));
    }

    public function create()
    {
        return view('adminpanel::gallery.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean'
        ]);

        $uploadPath = public_path('uploads/galleries');

        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true, true);
        }

        foreach ($request->file('images') as $file) {
            $fileName = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
            $file->move($uploadPath, $fileName);
            $imagePath = 'uploads/galleries/' . $fileName;

            Gallery::create([
                'title' => $request->title, // Title will be applied to all if provided, or null
                'image_path' => $imagePath,
                'is_active' => $request->has('is_active') ? true : false,
            ]);
        }

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery images uploaded successfully.');
    }

    public function destroy(Gallery $gallery)
    {
        $fullPath = public_path($gallery->image_path);

        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }

        $gallery->delete();

        return redirect()->route('admin.gallery.index')->with('success', 'Image deleted completely.');
    }
}
