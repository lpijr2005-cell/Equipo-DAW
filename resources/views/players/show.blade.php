@extends('layout.layout')

@section('title', 'Jugadores')

@section('content')

<h1>{{ $player->name }}</h1>
<img src="{{ asset('storage/' . $player->photo) }}" width="300">
<p>Twitter: {{ $player->twitter }}</p>
<p>Instagram: {{ $player->instagram }}</p>
<p>Twitch: {{ $player->twitch }}</p>
<p>Posicion: {{ $player->posicion }}</p>
<p>Titular: {{ $player->titular ? 'Sí' : 'No' }}</p>

@endsection
