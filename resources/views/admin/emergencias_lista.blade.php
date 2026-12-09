@extends('admin.menu')

@section('title', 'Historial de Emergencias')

@section('content')

<div style="margin-bottom:12px;">
    <a href="{{ route('emergencias.create') }}" class="btn-registrar" style="margin-top:0;">
        + Nueva emergencia
    </a>
</div>

<div class="titulo">Historial de Emergencias</div>

<div class="historial">

    @if($emergencias->isEmpty())

        Aún no hay emergencias registradas.

    @else

        @foreach($emergencias as $emergencia)

            <div class="registro">

                <div>
                    <p><strong>Fecha:</strong> {{ $emergencia->fecha }}</p>
                    <p><strong>Tipo:</strong> {{ $emergencia->tipo }}</p>
                    <p><strong>Lugar:</strong> {{ $emergencia->lugar }}</p>
                    <p><strong>Personas atendidas:</strong> {{ $emergencia->personas_atendidas }}</p>
                    <p><strong>Descripción:</strong> {{ $emergencia->descripcion }}</p>
                    <p><strong>Participantes:</strong></p>

                    @forelse($emergencia->voluntarios as $voluntario)
                        {{ $voluntario->nombre }} {{ $voluntario->apellido }}<br>
                    @empty
                        Sin participantes registrados
                    @endforelse
                </div>

                <form action="{{ route('emergencias.destroy', $emergencia->id) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <button class="eliminar" type="submit"
                        onclick="return confirm('¿Desea eliminar esta emergencia?')">
                        Eliminar
                    </button>
                </form>

            </div>

        @endforeach

    @endif

</div>

@endsection