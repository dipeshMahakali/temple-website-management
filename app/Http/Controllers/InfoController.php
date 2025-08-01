<?php

namespace App\Http\Controllers;

use App\Models\Information;
use Illuminate\Http\Request;

class InfoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.pages.information.index');
    }
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'addres' => 'required',
            'mobile' => 'required',
            'email' => 'required',
        ]);
        Information::create([
            'address' => $request->addres,
            'mobile_no' => $request->mobile,
            'email' => $request->email,
            'show' => 0,
        ]);
        return redirect('/info-add')->with('success', 'Info-added Successfully.');
    }

    public function create()
    {
        $info = Information::all();
        return response()->json(['info' => $info]);
    }

    public function showContact()
    {
        $contactinfo = Information::latest()->first();
        // dd($contactinfo->toArray());
        return response()->json(['contactinfo' => $contactinfo]);
    }
    public function show()
    {
        return view('admin.pages.information.list');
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
        $info = Information::find($id);
        $info->delete();
        return redirect('/info-list')->with('success', 'Information Deleted Successfully.');
    }
}
