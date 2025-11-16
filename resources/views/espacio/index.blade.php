@extends('layout')

@section('title','Espacios')

@section('contenido')
    <div class="d-flex justify-content-between mb-3">
        <h3>Espacios</h3>
    </div>

    <div class="d-flex justify-content-between mb-3">
        <a href="{{ route('espacios.create') }}" class="btn btn-success">Nuevo espacio</a>
    </div>

    @if(isset($espacios) && $espacios->count())
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Tipo</th>
                    <th>Capacidad</th>
                    <th>Ubicación</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($espacios as $esp)
                <tr>
                    <td>{{ $esp->id }}</td>
                    <td>{{ $esp->nombre }}</td>
                    <td>{{ $esp->tipo }}</td>
                    <td>{{ $esp->capacidad }}</td>
                    <td>{{ $esp->ubicacion }}</td>
                    <td>
                        <a href="{{ route('espacios.show', $esp) }}" class="btn btn-sm btn-primary">Ver</a>
                        <a href="{{ route('espacios.edit', $esp) }}" class="btn btn-sm btn-secondary">Editar</a>
                        <form action="{{ route('espacios.destroy', $esp) }}" method="POST" style="display:inline" onsubmit="return confirm('¿Eliminar espacio?');">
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
            {{ $espacios->links() }}
        </div>
    @else
        <div class="alert alert-info">No hay espacios registrados.</div>
    @endif

@endsection
