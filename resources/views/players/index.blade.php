@extends('layout.layout')

@section('title', 'Jugadores')

@section('content')
    <div class="container mt-4">
        <h1>Jugadores</h1>
        <div class="row align-items-stretch">
            @foreach ($players as $player)
                <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-4 d-flex justify-content-center">
                    <div class="card h-100 shadow-lg rounded"
                        @auth onclick="window.location='{{ route('players.show', $player) }}'" @endauth
                        style="cursor:pointer; transition: transform 0.2s;">

                        <img src="{{ asset('storage/' . $player->photo) }}" class="card-img-top img-fluid rounded-top"
                            alt="{{ $player->name }}">

                        <div class="card-body text-center d-flex flex-column">
                            <h5 class="card-title">{{ $player->name }}</h5>
                            @if (Auth::check() && Auth::user()->rol === 'admin')
                                <a href="{{ route('players.edit', $player) }}" class="btn btn-warning btn-sm"
                                    onclick="event.stopPropagation();">
                                    Editar
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>



    <style>
        .card:hover {
            transform: translateY(-5px);
        }
    </style>
@endsection
