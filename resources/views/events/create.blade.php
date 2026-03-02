@extends('layout.layout')

@section('title', 'Añadir Evento')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="bg-secondary rounded shadow p-4">
                    <h1 class="text-center text-white mb-4">Añadir Evento</h1>

                    <form action="{{ route('events.store') }}" method="post" enctype="multipart/form-data">
                        @csrf


                        <div class="mb-3">
                            <label for="name" class="form-label text-white">Nombre</label>
                            <input type="text" id="name" name="name" class="form-control" required>
                            @error('name')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="mb-3">
                            <label for="description" class="form-label text-white">Descripción</label>
                            <input type="text" id="description" name="description" class="form-control">
                            @error('description')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="mb-3">
                            <label for="location" class="form-label text-white">Localización</label>
                            <input type="text" id="location" name="location" class="form-control">
                            @error('location')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="mb-3">
                            <label for="map" class="form-label text-white">Mapa</label>
                            <input type="text" id="map" name="map" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label for="date" class="form-label text-white">Descripción</label>
                            <input type="date" id="date" name="date" class="form-control">
                            @error('date')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="hour" class="form-label text-white">Hora</label>
                            <input type="time" id="hour" name="hour" class="form-control">
                            @error('hour')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>



                        <div class="mb-3">
                            <label for="type" class="form-label text-white">Tipo</label>
                            <select id="type" name="type" class="form-select">
                                <option value="None">-- Selecciona tipo --</option>
                                <option value="Official">Oficial</option>
                                <option value="Exhibition">Exhibicion</option>
                                <option value="charity">Caridad</option>
                            </select>
                        </div>


                        <div class="mb-3">
                            <label for="tags" class="form-label text-white">Tags</label>
                            <input type="text" id="tags" name="tags" class="form-control">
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
