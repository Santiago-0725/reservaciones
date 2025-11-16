@php
    $isEdit = isset($espacio);
    $action = $isEdit ? route('espacios.update', $espacio) : route('espacios.store');
@endphp

<form method="POST" action="{{ $action }}">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input name="nombre" class="form-control" value="{{ old('nombre') ?? ($espacio->nombre ?? '') }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Tipo</label>
        <input name="tipo" class="form-control" value="{{ old('tipo') ?? ($espacio->tipo ?? '') }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Capacidad</label>
        <input type="number" name="capacidad" class="form-control" value="{{ old('capacidad') ?? ($espacio->capacidad ?? '') }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Ubicación</label>
        <input name="ubicacion" class="form-control" value="{{ old('ubicacion') ?? ($espacio->ubicacion ?? '') }}">
    </div>

    <button class="btn btn-primary">{{ $isEdit ? 'Actualizar' : 'Guardar' }}</button>
</form>
