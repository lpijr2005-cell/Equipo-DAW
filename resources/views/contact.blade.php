@extends('layout.layout')

@section('title', 'Contactanos')

@section('content')
<div class="container mt-5 d-flex justify-content-center">
    <form action="{{ route('contact.send') }}" method="POST" 
          class="p-4 bg-dark text-light shadow-lg rounded border border-secondary" 
          style="width: 100%; max-width: 500px;">
        @csrf

        <h2 class="mb-4 text-center">Contacto</h2>

        
        <div class="mb-3">
            <label for="name" class="form-label">Nombre:</label>
            <input type="text" name="name" id="name" 
                   value="{{ auth()->user()->name ?? old('name') }}" 
                   class="form-control bg-secondary text-white border-0" 
                   >
            @error('name')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        
        <div class="mb-3">
            <label for="subject" class="form-label">Asunto:</label>
            <input type="text" name="subject" id="subject" 
                   value="{{ old('subject') }}" 
                   class="form-control bg-secondary text-white border-0">
            @error('subject')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        
        <div class="mb-3">
            <label for="text" class="form-label">Mensaje:</label>
            <textarea name="text" id="text" rows="5" 
                      class="form-control bg-secondary text-white border-0">{{ old('text') }}</textarea>
            @error('text')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        
        <div class="d-grid mt-3">
            <button type="submit" class="btn btn-info fw-bold">Enviar</button>
        </div>

       
        

    </form>
</div>
@endsection
