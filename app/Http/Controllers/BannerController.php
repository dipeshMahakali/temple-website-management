<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.pages.banner.index');
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'bannerimage' => 'required|image',
            'quotes' => 'required|string'
        ]);
        $imagePath = $request->file('bannerimage')->resize(1920, 800)->store('images', 'public');
        Banner::create([
            'image_link' => $imagePath,
            'quotes' => $request->quotes,
        ]);
        return redirect('banner-add')->with('success', 'Image Added for Banner.');
    }
    public function create()
    {
        $banner = Banner::all();
        // dd($banner->toArray());
        return response()->json(['banner' => $banner]);
    }


    /**
     * Display the specified resource.
     */
    public function show()
    {
        return view('admin.pages.banner.list');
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
        $ban = Banner::findOrFail($id);
        // dd($ban->toArray());
        $ban->delete();
        return redirect('/banner-list')->with('success', 'Deleted Successfully.');
    }
}
