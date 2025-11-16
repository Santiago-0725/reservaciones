@extends('layout')

@section('title','Reservación')

@section('contenido')
    <h3>Reservación #{{ $reserva->id }}</h3>

    <ul class="list-group">
        <li class="list-group-item"><strong>Espacio:</strong> {{ $reserva->espacio->nombre ?? '-' }}</li>
        <li class="list-group-item"><strong>Solicitante:</strong> {{ $reserva->solicitante }}</li>
        <li class="list-group-item"><strong>Fecha:</strong> {{ $reserva->fecha }}</li>
        <li class="list-group-item"><strong>Hora inicio:</strong> {{ $reserva->hora_inicio }}</li>
        <li class="list-group-item"><strong>Hora fin:</strong> {{ $reserva->hora_fin }}</li>
        <li class="list-group-item"><strong>Motivo:</strong> {{ $reserva->motivo }}</li>
    </ul>

    <div class="mt-3">
        <a href="{{ route('reservas.index') }}" class="btn btn-secondary">Volver</a>
        <a href="{{ route('reservas.edit', $reserva) }}" class="btn btn-primary">Editar</a>
    </div>

@endsection
