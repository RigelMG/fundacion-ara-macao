@extends('admin.menu')

@section('title', 'Registrar Emergencia')

@section('content')

<section class="formulario">

    <h2>Registrar Emergencia Atendida</h2>

    <form action="{{ route('emergencias.store') }}" method="POST">
        @csrf

        <div class="fila cuatro">

            <div class="campo">
                <label>Fecha</label>
                <input type="date" name="fecha" value="{{ old('fecha') }}" required>
            </div>

            <div class="campo">
                <label>Tipo</label>
                <select name="tipo" required>
                    <option value="">Seleccione</option>
                    @foreach(['Inundación', 'Incendio', 'Terremoto', 'Deslizamiento', 'Otro'] as $tipo)
                        <option value="{{ $tipo }}" {{ old('tipo') == $tipo ? 'selected' : '' }}>
                            {{ $tipo }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="campo">
                <label>Lugar</label>
                <input type="text" name="lugar" value="{{ old('lugar') }}" minlength="3" maxlength="150" required>
            </div>

            <div class="campo">
                <label>Personas Atendidas</label>
                <input type="number" name="personas" min="1" max="1000000" step="1"
                       class="sin-flechas"
                       placeholder="Ingrese la cantidad"
                       value="{{ old('personas') }}" required>
            </div>

        </div>

        <div class="campo">
            <label>Descripción</label>
            <textarea name="descripcion" minlength="10" maxlength="5000" required>{{ old('descripcion') }}</textarea>
        </div>

        <div class="campo">
            <label>Participantes</label>

            <div class="participantes">
                @foreach($voluntarios as $voluntario)
                    <label>
                        <input type="checkbox"
                               name="participantes[]"
                               value="{{ $voluntario->id }}"
                               {{ in_array($voluntario->id, old('participantes', [])) ? 'checked' : '' }}>
                        {{ $voluntario->nombre }} {{ $voluntario->apellido }}
                    </label>
                @endforeach

                @if($voluntarios->isEmpty())
                    No hay voluntarios registrados.
                @endif
            </div>
        </div>

         @error('participantes')
    <div class="text-danger mt-2">
        {{ $message }}
    </div>
@enderror

@error('participantes.*')
    <div class="text-danger mt-2">
        {{ $message }}
    </div>
@enderror
        <button type="submit" class="btn-registrar">Registrar</button>
        <a href="{{ route('emergencias.index') }}" style="margin-left:10px; font-size:14px;">Ver historial</a>

    </form>

</section>

@endsection