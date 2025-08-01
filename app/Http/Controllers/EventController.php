<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.pages.event.index');
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'title' => 'required',
            'eventimage' => 'required|image',
            'time_of_event' => 'required',
            'location' => 'required',
            'description' => 'required',
        ]);
        $imagePath = $request->file('eventimage')->store('images', 'public');
        Event::create([
            'title' => $request->title,
            'image_link' => $imagePath,
            'description' => $request->description,
            'location' => $request->location,
            'time_of_event' => $request->time_of_event,
        ]);
        return redirect('event-add')->with('success', 'Event Details Added Successfully.');
    }
    public function create()
    {
        $event = Event::all();
        return response()->json(['events' => $event]);
    }
    public function show()
    {
        return view('admin.pages.event.list');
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
        $event = Event::find($id);
        $event->delete();
        return redirect('/event-list')->with('success', 'Event Deleted Successfully.');
    }
}
