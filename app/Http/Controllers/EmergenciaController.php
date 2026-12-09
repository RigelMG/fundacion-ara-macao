<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Emergencia;
use App\Models\Voluntario;

class EmergenciaController extends Controller
{
    public function create()
    {
        $voluntarios = Voluntario::orderBy('nombre')->get();

        return view('admin.emergencias', compact('voluntarios'));
    }

    public function store(Request $request)
    {
        $lugar = 'regex:/^[\p{L}\p{M}\p{N} .,#()\/-]+$/u';

        $datos = $request->validate([
            'fecha' => 'required|date',
            'tipo' => 'required|in:Inundación,Incendio,Terremoto,Deslizamiento,Otro',
            'lugar' => ['required', 'string', 'min:3', 'max:150', $lugar],
            'personas' => 'required|integer|min:1|max:1000000',
            'descripcion' => 'required|string|min:10|max:5000',
            'participantes' => 'required|array|min:1',
            'participantes.*' => 'required|integer|distinct|exists:voluntarios,id',

        ], [
            'fecha.required' => 'La fecha es obligatoria.',
            'tipo.required' => 'Selecciona el tipo de emergencia.',
            'tipo.in' => 'Selecciona un tipo de emergencia de la lista.',
            'lugar.required' => 'El lugar de la emergencia es obligatorio.',
            'lugar.regex' => 'El lugar contiene caracteres no permitidos.',
            'personas.required' => 'Indica cuántas personas fueron atendidas.',
            'personas.integer' => 'La cantidad de personas atendidas debe ser un número entero.',
            'personas.min' => 'Debe registrarse al menos una persona atendida.',
            'descripcion.required' => 'La descripción de la emergencia es obligatoria.',
            'descripcion.min' => 'La descripción debe tener al menos 10 caracteres.',
            'descripcion.max' => 'La descripción no puede superar los 5,000 caracteres.',

            'participantes.required' => 'Debes seleccionar al menos un participante.',
            'participantes.array' => 'La selección de participantes no es válida.',
            'participantes.min' => 'Debes seleccionar al menos un participante.',
            'participantes.*.required' => 'La selección de participantes no es válida.',
            'participantes.*.integer' => 'Uno de los participantes seleccionados no es válido.',
            'participantes.*.distinct' => 'No selecciones dos veces al mismo voluntario.',
            'participantes.*.exists' => 'Uno de los voluntarios seleccionados no existe.',
        ]);

        $emergencia = Emergencia::create([
            'fecha' => $datos['fecha'],
            'tipo' => $datos['tipo'],
            'lugar' => $datos['lugar'],
            'personas_atendidas' => $datos['personas'],
            'descripcion' => $datos['descripcion'],
        ]);

        $emergencia->voluntarios()->sync($datos['participantes']);

        return redirect()->route('emergencias.index')
            ->with('success', 'Emergencia registrada correctamente');
    }

    public function index()
    {
        $emergencias = Emergencia::with('voluntarios')
            ->orderBy('fecha', 'desc')
            ->get();

        return view('admin.emergencias_lista', compact('emergencias'));
    }

    public function destroy($id)
    {
        $emergencia = Emergencia::findOrFail($id);
        $emergencia->delete();

        return redirect()->route('emergencias.index')
            ->with('success', 'Emergencia eliminada correctamente');
    }
}
