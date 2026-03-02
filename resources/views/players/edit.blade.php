@extends('layout.layout')

@section('title', 'Editar Jugador')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="bg-secondary rounded shadow p-4">
                <h1 class="text-center text-white mb-4">Editar Jugador</h1>
                
                <form action="{{ route('players.update', $player) }}" 
                      method="post" 
                      enctype="multipart/form-data">
                    
                    @csrf
                    @method('PUT')
                    
                    
                    <div class="mb-3">
                        <label for="name" class="form-label text-white">Nombre</label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               class="form-control"
                               value="{{ old('name', $player->name) }}"
                               required>
                        @error('name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    
                    <div class="mb-3">
                        <label for="twitter" class="form-label text-white">Twitter/X</label>
                        <input type="text" 
                               id="twitter" 
                               name="twitter" 
                               class="form-control"
                               value="{{ old('twitter', $player->twitter) }}">
                        @error('twitter')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    
                    <div class="mb-3">
                        <label for="instagram" class="form-label text-white">Instagram</label>
                        <input type="text" 
                               id="instagram" 
                               name="instagram" 
                               class="form-control"
                               value="{{ old('instagram', $player->instagram) }}">
                        @error('instagram')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    
                    <div class="mb-3">
                        <label for="twitch" class="form-label text-white">Twitch</label>
                        <input type="text" 
                               id="twitch" 
                               name="twitch" 
                               class="form-control"
                               value="{{ old('twitch', $player->twitch) }}">
                        @error('twitch')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    
                    <div class="mb-3">
                        <label for="photo" class="form-label text-white">Foto</label>
                        <input type="file" id="photo" name="photo" class="form-control">

                        @if($player->photo)
                            <div class="mt-2">
                                <img src="{{ asset('storage/'.$player->photo) }}" 
                                     width="120" 
                                     class="rounded">
                            </div>
                        @endif
                    </div>
                    
                    
                    <div class="mb-3">
                        <label for="posicion" class="form-label text-white">Posición</label>
                        <select id="posicion" name="posicion" class="form-select">
                            <option value="None">-- Selecciona posición --</option>
                            <option value="Toplaner" {{ $player->posicion == 'Toplaner' ? 'selected' : '' }}>Top</option>
                            <option value="Jungle" {{ $player->posicion == 'Jungle' ? 'selected' : '' }}>Jungla</option>
                            <option value="Midlaner" {{ $player->posicion == 'Midlaner' ? 'selected' : '' }}>Mid</option>
                            <option value="ADcarry" {{ $player->posicion == 'ADcarry' ? 'selected' : '' }}>ADcarry</option>
                            <option value="Support" {{ $player->posicion == 'Support' ? 'selected' : '' }}>Soporte</option>
                        </select>
                    </div>
                    
                    
                    <div class="form-check mb-3">
                        <input type="checkbox" 
                               id="titular" 
                               name="titular" 
                               value="1" 
                               class="form-check-input"
                               {{ $player->titular ? 'checked' : '' }}>
                        <label for="titular" class="form-check-label text-white">Titular</label>
                    </div>
                    
                    
                    <div class="form-check mb-4">
                        <input type="checkbox" 
                               id="visible" 
                               name="visible" 
                               value="1"
                               class="form-check-input"
                               {{ $player->visible ? 'checked' : '' }}>
                        <label for="visible" class="form-check-label text-white">Visible</label>
                    </div>
                    
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('players.index') }}" 
                           class="btn btn-outline-light">
                           Cancelar
                        </a>
                        <input type="submit" 
                               value="Actualizar" 
                               class="btn btn-light">
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
