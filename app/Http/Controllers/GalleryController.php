<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.pages.gallery.index');
    }

    /**
     * Show the form for creating a new resource.
     */


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'galleryimage' => 'required|image',
            'description' => 'required|string'
        ]);
        $imagePath = $request->file('galleryimage')->store('images', 'public');
        Gallery::create([
            'image_link' => $imagePath,
            'description' => $request->description,
        ]);
        return redirect('gallery-add')->with('success', 'Image Added to Gallery.');
    }

    /**
     * Display the specified resource.
     */
    public function create()
    {
        $galery = Gallery::all();
        // dd($galery->toArray());
        // return view('admin.pages.gallery.list', ['gallery' => $galery]);
        return response()->json(['galery' => $galery]);
    }
    public function show()
    {
        return view('admin.pages.gallery.list');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // dd($id);
        $gal = Gallery::find($id);
        // dd($gal->toArray());
        $gal->delete();
        return redirect('gallery-list')->with('success', 'Image Deleted Successfully');
    }
}
