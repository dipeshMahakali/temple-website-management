<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.pages.about.index');
    }


    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'title' => 'required',
            'subtitle' => 'required',
            'description' => 'required|string',
            'aboutimage' => 'required|image',
        ]);
        $imagePath = $request->file('aboutimage')->store('images', 'public');
        About::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'description' => $request->description,
            'image_link' => $imagePath,
        ]);
        return redirect('about-add')->with('success', 'About Details Added Successfully.');
    }

    public function create()
    {
        $about = About::all();
        return response()->json(['about' => $about]);
    }
    /**
     * Display the specified resource.
     */
    public function show()
    {
        return view('admin.pages.about.list');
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
        $about = About::find($id);
        $about->delete();
        return redirect('/about-list')->with('success', 'Data Deleted Successfully.');
    }
}
