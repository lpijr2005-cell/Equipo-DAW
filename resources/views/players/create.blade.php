@extends('layout.layout')

@section('title', 'Añadir Jugador')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="bg-secondary rounded shadow p-4">
                <h1 class="text-center text-white mb-4">Añadir Jugador</h1>
                
                <form action="{{ route('players.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    
                    
                    <div class="mb-3">
                        <label for="name" class="form-label text-white">Nombre</label>
                        <input type="text" id="name" name="name" class="form-control" required>
                        @error('name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    
                    <div class="mb-3">
                        <label for="twitter" class="form-label text-white">Twitter/X</label>
                        <input type="text" id="twitter" name="twitter" class="form-control">
                        @error('twitter')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    
                    <div class="mb-3">
                        <label for="instagram" class="form-label text-white">Instagram</label>
                        <input type="text" id="instagram" name="instagram" class="form-control">
                        @error('instagram')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    
                    <div class="mb-3">
                        <label for="twitch" class="form-label text-white">Twitch</label>
                        <input type="text" id="twitch" name="twitch" class="form-control">
                        @error('twitch')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    
                    <div class="mb-3">
                        <label for="photo" class="form-label text-white">Foto</label>
                        <input type="file" id="photo" name="photo" class="form-control">
                    </div>
                    
                    
                    <div class="mb-3">
                        <label for="posicion" class="form-label text-white">Posición</label>
                        <select id="posicion" name="posicion" class="form-select">
                            <option value="None">-- Selecciona posición --</option>
                            <option value="Toplaner">Top</option>
                            <option value="Jungle">Jungla</option>
                            <option value="Midlaner">Mid</option>
                            <option value="ADcarry">ADcarry</option>
                            <option value="Support">Soporte</option>
                        </select>
                    </div>
                    
                    
                    <div class="form-check mb-3">
                        <input type="checkbox" id="titular" name="titular" value="1" class="form-check-input">
                        <label for="titular" class="form-check-label text-white">Titular</label>
                    </div>
                    
                    
                    <div class="form-check mb-4">
                        <input type="checkbox" id="visible" name="visible" class="form-check-input">
                        <label for="visible" class="form-check-label text-white">Visible</label>
                    </div>
                    
                    
                    <div class="d-flex justify-content-end gap-2">
                        <input type="reset" value="Borrar" class="btn btn-outline-light">
                        <input type="submit" value="Añadir" class="btn btn-light">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection