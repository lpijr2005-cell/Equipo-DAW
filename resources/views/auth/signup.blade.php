@extends('layout.layout')

@section('content')
    <div class="container mt-5 d-flex justify-content-center">
    <form action="{{ route('signup') }}" method="post" class="p-4 bg-dark text-light shadow-lg rounded border border-secondary" style="width: 100%; max-width: 500px;">
        @csrf

        <div class="mb-3">
            <label for="username" class="form-label">Nombre de usuario:</label><br>
            <input type="text" name="username" id="username" value="{{ old('username') }}" 
                   class="form-control bg-secondary text-white border-0">
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Nombre completo:</label><br>
            <input type="text" name="name" id="name" value="{{ old('name') }}" 
                   class="form-control bg-secondary text-white border-0">
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email:</label><br>
            <input type="email" id="email" name="email" value="{{ old('email') }}" 
                   class="form-control bg-secondary text-white border-0">
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Contraseña:</label><br>
            <input type="password" name="password" id="password" 
                   class="form-control bg-secondary text-white border-0">
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label">Repite la contraseña:</label><br>
            <input type="password" id="password_confirmation" name="password_confirmation" 
                   class="form-control bg-secondary text-white border-0">
        </div>

        <div class="d-grid">
            <input type="submit" value="Registrarse" class="btn btn-info fw-bold">
        </div>
    </form>
</div>
@endsection