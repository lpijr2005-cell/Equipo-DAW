@extends('layout.layout')

@section('title', 'Eventos')



@section('content')
    <h1>Eventos próximos</h1>

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Listado de Eventos</h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered align-middle mb-0">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Localización</th>
                            <th>Fecha</th>
                            <th>Tipo</th>
                            @if (Auth::check() && Auth::user()->rol === 'admin')
                                <th>Acciones</th>
                            @endif

                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($events as $event)
                            @if ($event->visible)
                                <tr @auth onclick="window.location='{{ route('events.show', $event->id) }}'" @endauth>

                                    <td>{{ $event->name }}</td>
                                    <td>{{ $event->description }}</td>
                                    <td>{{ $event->location }}</td>
                                    <td class="text-center">
                                        {{ \Carbon\Carbon::parse($event->date)->format('d/m/Y') }}
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-primary">
                                            {{ $event->type }}
                                        </span>
                                    </td>
                                    @if (Auth::check() && Auth::user()->rol === 'admin')
                                        <td class="text-center">
                                            <a href="{{ route('events.edit', $event->id) }}"
                                                class="btn btn-outline-primary btn-sm">
                                                Editar
                                            </a>
                                            <form action="{{ route('events.destroy', $event->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-outline-danger btn-sm"
                                                    onclick="return confirm('¿Seguro que deseas eliminar este evento?')">
                                                    <i class="bi bi-trash"></i> Eliminar
                                                </button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
