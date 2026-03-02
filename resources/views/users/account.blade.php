@extends('layout.layout')

@section('title', 'Cuenta')

@section('content')
    <h1>Bienvenido a tu cuenta {{ Auth::user()->name }}</h1>

    @auth
        <ul>
            <li><strong>Usuario:</strong> {{ Auth::user()->username }}</li>
            <li><strong>Email:</strong> {{ Auth::user()->email }}</li>
            <li><strong>Rol actual:</strong> {{ Auth::user()->rol }}</li>
        </ul>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Cerrar sesión</button>

        </form>

        @if (Auth::check() && Auth::user()->rol === 'admin')
                <div style="color: red;">
                    <p>Tienes privilegios de administrador.</p>
                </div>
        @endif
    @endauth
@endsection
