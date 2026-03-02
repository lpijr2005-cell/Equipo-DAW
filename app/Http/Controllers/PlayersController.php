<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Player;

class PlayersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $players = Player::visible()->get();

        return view('players.index', compact('players'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('players.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $path = $request->file('photo')->store('players', 'public');


        $player = Player::create([
            'name' => $request->name,
            'twitter' => $request->twitter,
            'instagram' => $request->instagram,
            'twitch' => $request->twitch,
            'photo' => $path,
            'visible' => $request->has('visible'),
            'posicion' => $request->posicion,
            'titular' => $request->has('titular'),

        ]);

        return redirect()->route('players.show', $player);
    }

    /**
     * Display the specified resource.
     */
    public function show(Player $player)
    {
        return view('players.show', compact('player'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Player $player)
    {
        return view('players.edit', compact('player'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Player $player)
    {
        $datos = $request->validate([
        'name' => 'required|string|max:255',
        'twitter' => 'nullable|string|max:255',
        'instagram' => 'nullable|string|max:255',
        'twitch' => 'nullable|string|max:255',
        'photo' => 'nullable|image',
        'posicion' => 'required|string',
    ]);

    $datos['titular'] = $request->has('titular');
    $datos['visible'] = $request->has('visible');

    if ($request->hasFile('photo')) {
        $data['photo'] = $request->file('photo')->store('players', 'public');
    }

    $player->update($datos);

    return redirect()->route('players.index')
                     ->with('success', 'Jugador actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Player $player)
    {
        $player->delete();  // Use forceDelete() if soft deleting

        return redirect()->route('players.index')->with('success', 'Jugador eliminado con éxito.');
    }
}
