<?php

namespace App\Http\Controllers;

use App\Models\Introduction;
use Illuminate\Http\Request;

class IntroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.pages.introduction.index');
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'title' => 'required',
            'subtitle' => 'required',
            'description' => 'required',
        ]);
        Introduction::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'description' => $request->description,
        ]);
        return redirect('/intro-add')->with('success', 'Intro-added Successfully.');
    }

    public function create()
    {
        $intro = Introduction::all();
        return response()->json(['intro' => $intro]);
    }
    public function show()
    {
        return view('admin.pages.introduction.list');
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
        $intro = Introduction::find($id);
        $intro->delete();
        return redirect('/intro-list')->with('success', 'Deleted Successfully.');
    }
}
