@extends('layout')

@section('title', 'Reservaciones')

@section('contenido')
    <div class="d-flex justify-content-between mb-3">
        <h3>Reservaciones</h3>
        <a href="{{ route('reservas.create') }}" class="btn btn-success">Crear reservación</a>
    </div>

    @if(isset($reservas) && $reservas->count())
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Espacio</th>
                    <th>Solicitante</th>
                    <th>Fecha</th>
                    <th>Hora inicio</th>
                    <th>Hora fin</th>
                    <th>Motivo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reservas as $res)
                <tr>
                    <td>{{ $res->id }}</td>
                    <td>{{ $res->espacio->nombre ?? '-' }}</td>
                    <td>{{ $res->solicitante }}</td>
                    <td>{{ $res->fecha }}</td>
                    <td>{{ $res->hora_inicio }}</td>
                    <td>{{ $res->hora_fin }}</td>
                    <td>{{ $res->motivo }}</td>
                    <td>
                        <a href="{{ route('reservas.show', $res) }}" class="btn btn-sm btn-primary">Ver</a>
                        <a href="{{ route('reservas.edit', $res) }}" class="btn btn-sm btn-secondary">Editar</a>
                        <form action="{{ route('reservas.destroy', $res) }}" method="POST" style="display:inline" onsubmit="return confirm('¿Eliminar reservación?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">
        {{ $reservas->links() }}
    </div>
    @else
        <div class="alert alert-info">No hay reservaciones registradas.</div>
    @endif

@endsection