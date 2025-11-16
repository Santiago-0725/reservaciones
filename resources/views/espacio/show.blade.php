@extends('layout')

@section('title','Espacio')

@section('contenido')
    <h3>Espacio #{{ $espacio->id }}</h3>

    <ul class="list-group">
        <li class="list-group-item"><strong>Nombre:</strong> {{ $espacio->nombre }}</li>
        <li class="list-group-item"><strong>Tipo:</strong> {{ $espacio->tipo }}</li>
        <li class="list-group-item"><strong>Capacidad:</strong> {{ $espacio->capacidad }}</li>
        <li class="list-group-item"><strong>Ubicación:</strong> {{ $espacio->ubicacion }}</li>
    </ul>

    <div class="mt-3">
        <a href="{{ route('espacios.index') }}" class="btn btn-secondary">Volver</a>
        <a href="{{ route('espacios.edit', $espacio) }}" class="btn btn-primary">Editar</a>
    </div>

@endsection
