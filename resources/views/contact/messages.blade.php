@extends('layout.layout')

@section('content')
    <div class="container mt-5">
        <h2 class="text-light mb-4">Mensajes de Contacto</h2>

        <table class="table table-dark table-striped table-hover shadow-lg rounded">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Asunto</th>
                    <th>Mensaje</th>
                    <th>Leído</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                @forelse($messages as $msg)
                    <tr>
                        <td>{{ $msg->id }}</td>
                        <td>{{ $msg->name }}</td>
                        <td>{{ $msg->subject }}</td>
                        <td>{{ $msg->text }}</td>
                        <td>{{ $msg->readed ? 'Sí' : 'No' }}</td>
                        <td>{{ $msg->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No hay mensajes aún.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
