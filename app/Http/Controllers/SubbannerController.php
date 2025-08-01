<?php

namespace App\Http\Controllers;

use App\Models\Subbanner;
use Illuminate\Http\Request;

class SubbannerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.pages.subbanner.index');
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'subbannerimage' => 'required'
        ]);
        $imagePath = $request->file('subbannerimage')->store('images', 'public');
        Subbanner::create([
            'img_link' => $imagePath,
        ]);
        return redirect('subbaner-add')->with('success', 'Image Added to Sub-Banner.');
    }
    public function create()
    {
        $subbaner = Subbanner::all();
        return response()->json(['subbaner' => $subbaner]);
    }

    public function show()
    {
        return view('admin.pages.subbanner.list');
    }

    public function showsubbaner()
    {
        $subbaner = Subbanner::latest()->first();
        return response()->json(['subbaner' => $subbaner]);
    }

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
        $sub = Subbanner::find($id);
        $sub->delete();
        return redirect('subbaner-list')->with('success', 'Deleted Successfully');
    }
}
