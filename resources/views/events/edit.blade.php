@extends('layout.layout')

@section('title', 'Editar evento')

@section('content')
    <form action="{{ route('events.update', $event->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        
        <div class="mb-3">
            <label for="name" class="form-label text-white">Nombre</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $event->name) }}"
                required>
            @error('name')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        
        <div class="mb-3">
            <label for="description" class="form-label text-black">Descripción</label>
            <input type="text" id="description" name="description" class="form-control"
                value="{{ old('description', $event->description) }}">
            @error('description')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        
        <div class="mb-3">
            <label for="location" class="form-label text-white">Localización</label>
            <input type="text" id="location" name="location" class="form-control"
                value="{{ old('location', $event->location) }}">
            @error('location')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        
        <div class="mb-3">
            <label for="map" class="form-label text-white">Mapa</label>
            <input type="text" id="map" name="map" class="form-control" value="{{ old('map', $event->map) }}">
        </div>

        
        <div class="mb-3">
            <label for="date" class="form-label text-white">Fecha</label>
            <input type="date" id="date" name="date" class="form-control"
                value="{{ old('date', \Carbon\Carbon::parse($event->date)->format('Y-m-d')) }}">
            @error('date')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        
        <div class="mb-3">
            <label for="hour" class="form-label text-white">Hora</label>
            <input type="time" id="hour" name="hour" class="form-control"
                value="{{ old('hour', $event->hour) }}">
            @error('hour')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        
        <div class="mb-3">
            <label for="type" class="form-label text-white">Tipo</label>
            <select id="type" name="type" class="form-select">
                <option value="None">-- Selecciona tipo --</option>
                <option value="Official" {{ old('type', $event->type) == 'Official' ? 'selected' : '' }}>
                    Oficial
                </option>
                <option value="Exhibition" {{ old('type', $event->type) == 'Exhibition' ? 'selected' : '' }}>
                    Exhibición
                </option>
                <option value="charity" {{ old('type', $event->type) == 'charity' ? 'selected' : '' }}>
                    Caridad
                </option>
            </select>
        </div>

        
        <div class="mb-3">
            <label for="tags" class="form-label text-white">Tags</label>
            <input type="text" id="tags" name="tags" class="form-control"
                value="{{ old('tags', $event->tags) }}">
        </div>

        
        <div class="form-check mb-4">
            <input type="checkbox" id="visible" name="visible" class="form-check-input" value="1"
                {{ old('visible', $event->visible) ? 'checked' : '' }}>
            <label for="visible" class="form-check-label text-white">
                Visible
            </label>
        </div>

        
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('events.index') }}" class="btn btn-outline-light">
                Cancelar
            </a>
            <button type="submit" class="btn btn-light">
                Actualizar
            </button>
        </div>
    </form>

@endsection
