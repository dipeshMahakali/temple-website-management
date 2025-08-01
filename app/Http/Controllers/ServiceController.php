<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.pages.services.index');
    }
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'title' => 'required',
            'serviceimage' => 'required|image',
            'description' => 'required|string',
            'detail' => 'required',
        ]);
        $imagePath = $request->file('serviceimage')->store('images', 'public');
        Service::create([
            'title' => $request->title,
            'image_link' => $imagePath,
            'description' => $request->description,
            'detail_description' => $request->detail,
        ]);
        return redirect('service-add')->with('success', 'Service Details Added Successfully.');
    }

    public function create()
    {
        $service = Service::all();
        return response()->json(['service' => $service]);
    }
    public function show()
    {
        return view('admin.pages.services.list');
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
        $service = Service::find($id);
        $service->delete();
        return redirect('/service-list')->with('success', 'Service Deleted Successfully.');
    }
}
