@extends('layout.layout')

@section('content')
    <div class="container mt-5 d-flex justify-content-center">
    <form action="{{ route('login') }}" method="post" class="p-4 bg-dark text-light shadow-lg rounded border border-secondary" style="width: 100%; max-width: 400px;">
        @csrf

        <div class="mb-3">
            <label for="username" class="form-label">Nombre de usuario:</label><br>
            <input type="text" name="username" id="username" value="{{ old('username') }}" 
                   class="form-control bg-secondary text-white border-0">
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Contraseña:</label><br>
            <input type="password" name="password" id="password" 
                   class="form-control bg-secondary text-white border-0">
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="remember" id="remember" class="form-check-input">
            <label for="remember" class="form-check-label text-light">Recuerdame</label>
        </div>

        <div class="d-grid">
            <input type="submit" value="Enviar" class="btn btn-info fw-bold">
        </div>
    </form>
</div>
@endsection
