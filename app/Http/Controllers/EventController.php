<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Carbon\Carbon;
use Date;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $events = Event::where('visible', 1)
            ->where('date', '>=', Carbon::today())
            ->get();

        return view('events.index', compact('events'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('events.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $event = Event::create([
            'name' => $request->name,
            'description' => $request->description,
            'location' => $request->location,
            'map' => $request->map,
            'date' => $request->date,
            'hour' => $request->hour,
            'type' => $request->type,
            'tags' => $request->tags,
            'visible' => $request->has('visible'),
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        return view('events.show', compact('event'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
        'name' => 'required',
        'description' => 'nullable',
        'location' => 'nullable',
        'map' => 'nullable',
        'date' => 'required|date',
        'hour' => 'required',
        'type' => 'required',
        'tags' => 'nullable',
    ]);

    // Si el checkbox no está marcado, no se envía
    $validated['visible'] = $request->has('visible');

    $event->update($validated);

    return redirect()->route('events.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('events.index');
    }
}
