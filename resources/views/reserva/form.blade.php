@if(isset($reserva) && $reserva)
    <form action="{{ route('reservas.update', $reserva) }}" method="POST">
        @csrf
        @method('PUT')
@else
    <form action="{{ route('reservas.store') }}" method="POST">
        @csrf
@endif

    <div class="mb-3">
        <label class="form-label">Espacio</label>
        <select name="espacio_id" class="form-select mb-2">
            <option value="">-- Seleccione un espacio --</option>
            @isset($espacios)
                @foreach($espacios as $esp)
                    <option value="{{ $esp->id }}" {{ (old('espacio_id', $reserva->espacio_id ?? '') == $esp->id) ? 'selected' : '' }}>{{ $esp->nombre }}</option>
                @endforeach
            @endisset
        </select>

        <label class="form-label">Solicitante</label>
        <input type="text" name="solicitante" class="form-control"
               value="{{ old('solicitante', $reserva->solicitante ?? '') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Fecha</label>
        <input type="date" name="fecha" class="form-control"
               value="{{ old('fecha', $reserva->fecha ?? '') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Hora inicio</label>
        <input type="time" name="hora_inicio" class="form-control"
               value="{{ old('hora_inicio', $reserva->hora_inicio ?? '') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Hora fin</label>
        <input type="time" name="hora_fin" class="form-control"
               value="{{ old('hora_fin', $reserva->hora_fin ?? '') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Motivo</label>
        <textarea name="motivo" class="form-control">{{ old('motivo', $reserva->motivo ?? '') }}</textarea>
    </div>

    <button class="btn btn-primary">
        {{ isset($reserva) && $reserva ? 'Actualizar' : 'Guardar' }}
    </button>

</form>
