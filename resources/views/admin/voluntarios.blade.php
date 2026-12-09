@extends('admin.menu')

@section('title', 'Registrar Voluntario')

@section('content')

<section class="formulario">

    <h2>Registrar Voluntario</h2>

    <form action="{{ route('voluntarios.store') }}" method="POST">
        @csrf

        <div class="fila">

            <div class="campo">
                <label>Nombre</label>
                <input type="text" name="nombre" value="{{ old('nombre') }}" minlength="2" maxlength="100" pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ]+([ '-][A-Za-zÁÉÍÓÚÜÑáéíóúüñ]+)*" required>
            </div>

            <div class="campo">
                <label>Apellido</label>
                <input type="text" name="apellido" value="{{ old('apellido') }}" minlength="2" maxlength="100" pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ]+([ '-][A-Za-zÁÉÍÓÚÜÑáéíóúüñ]+)*" required>
            </div>

            <div class="campo">
                <label>Teléfono</label>
                <input type="text" name="telefono" value="{{ old('telefono') }}"
                       inputmode="numeric" maxlength="8" pattern="[0-9]{8}" placeholder="Opcional (8 números)">
            </div>

        </div>

        <button type="submit" class="btn-registrar">Registrar</button>
        <a href="{{ route('voluntarios.index') }}" style="margin-left:10px; font-size:14px;">Ver listado</a>

    </form>

</section>

@endsection