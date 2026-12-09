<?php

namespace App\Http\Controllers;

use App\Models\Voluntario;

class DisponibilidadVoluntarioController extends Controller
{
    public function index()
    {
        $disponibles = Voluntario::with('area')
            ->where('disponible', true)
            ->orderBy('nombre')
            ->orderBy('apellido')
            ->get();

        $noDisponibles = Voluntario::with('area')
            ->where('disponible', false)
            ->orderBy('nombre')
            ->orderBy('apellido')
            ->get();

        return view('admin.personal', compact('disponibles', 'noDisponibles'));
    }

    public function show($id)
    {
        $voluntario = Voluntario::with(['area', 'persona'])->findOrFail($id);

        return view('admin.voluntarios_disponibilidad_detalle', compact('voluntario'));
    }
}
