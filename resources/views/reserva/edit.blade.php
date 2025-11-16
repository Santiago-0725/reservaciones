@extends('layout')

@section('title','Editar reservación')

@section('contenido')
    <div class="container">
        <h1 class="mb-4">Editar reservación</h1>
        @include('reserva.form')
        <div class="mt-3">
            <a class="btn btn-secondary" href="{{ route('reservas.index') }}">Cancelar</a>
        </div>
    </div>
@endsection
