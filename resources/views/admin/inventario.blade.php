@extends('admin.menu')

@section('title', 'Inventario')

@section('content')

<section class="formulario">

    <h2>Agregar herramienta o equipo</h2>

    <form action="{{ route('inventario.store') }}" method="POST">
        @csrf

        <div class="fila cuatro">

            <div class="campo">
                <label>Artículo</label>
                <input type="text" name="articulo" value="{{ old('articulo') }}" minlength="2" maxlength="150" required>
            </div>

            <div class="campo">
                <label>Categoría</label>
                <select name="categoria" required>
                    @foreach(['Herramienta', 'Equipo', 'Primeros auxilios', 'Comunicación', 'Otro'] as $cat)
                        <option value="{{ $cat }}" {{ old('categoria') == $cat ? 'selected' : '' }}>
                            {{ $cat }}
                        </option>
                    @endforeach
                </select>
            </div>

          <div class="campo">
    <label>Cantidad</label>
    <input type="number" name="cantidad" min="1" max="1000000" step="1"
           class="sin-flechas"
           value="{{ old('cantidad', 1) }}" required>

            </div>

            <div class="campo">
                <label>Estado</label>
                <select name="estado" required>
                    @foreach(['Bueno', 'Regular', 'Malo'] as $estado)
                        <option value="{{ $estado }}" {{ old('estado') == $estado ? 'selected' : '' }}>
                            {{ $estado }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="campo">
                <label>Ubicación</label>
                <input type="text" name="ubicacion" value="{{ old('ubicacion') }}" minlength="2" maxlength="150" required>
            </div>

            <div class="campo">
                <label>Asignado a</label>
                <select name="voluntario_id">
                    <option value="">Sin asignar</option>
                    @foreach($voluntarios as $voluntario)
                        <option value="{{ $voluntario->id }}"
                            {{ old('voluntario_id') == $voluntario->id ? 'selected' : '' }}>
                            {{ $voluntario->nombre }} {{ $voluntario->apellido }}
                        </option>
                    @endforeach
                </select>
            </div>

        </div>

        <div class="acciones">
            <button type="submit" class="btn-registrar">Agregar</button>
        </div>

    </form>

</section>

<div style="margin-top: 25px;">

    <div class="titulo">Inventario</div>

    <div class="historial">

        @if($inventarios->isEmpty())

            Aún no hay artículos en el inventario.

        @else

            @foreach($inventarios as $item)

                <div class="registro">

                    <div>
                        <p>
                            <strong>{{ $item->articulo }}</strong>
                            @if($item->cantidad > 1)
                                (x{{ $item->cantidad }})
                            @endif
                            <small>· {{ $item->categoria }} · {{ $item->estado }}</small>
                        </p>
                        <p>
                            {{ $item->voluntario
                                ? $item->voluntario->nombre . ' ' . $item->voluntario->apellido
                                : 'Sin asignar' }}
                            - {{ $item->ubicacion }}
                            - {{ $item->created_at->format('d/m/Y') }}
                        </p>
                    </div>

                    <form action="{{ route('inventario.destroy', $item->id) }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <button class="eliminar" type="submit"
                            onclick="return confirm('¿Desea quitar este artículo del inventario?')">
                            Quitar 🗑
                        </button>
                    </form>

                </div>

            @endforeach

        @endif

    </div>

</div>

@endsection