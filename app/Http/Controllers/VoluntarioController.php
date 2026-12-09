<?php

namespace App\Http\Controllers;

use App\Models\Area;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Voluntario;

class VoluntarioController extends Controller
{
    public function create()
    {
        return redirect()->to(route('admin.dashboard') . '#registro-persona');
    }

    public function store(Request $request)
    {
        $nombre = 'regex:/^[\p{L}\p{M}]+(?:[ -][\p{L}\p{M}]+)*$/u';

        $datos = $request->validate([
            'nombre' => ['required', 'string', 'min:2', 'max:100', $nombre],
            'apellido' => ['required', 'string', 'min:2', 'max:100', $nombre],
            'telefono' => 'nullable|digits:8',
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.regex' => 'El nombre solo puede contener letras, tildes, espacios y guiones.',
            'apellido.required' => 'El apellido es obligatorio.',
            'apellido.regex' => 'El apellido solo puede contener letras, tildes, espacios y guiones.',
            'telefono.digits' => 'El teléfono debe contener exactamente 8 números, sin letras ni signos.',
        ]);

        Voluntario::create([
            'nombre' => $datos['nombre'],
            'apellido' => $datos['apellido'],
            'telefono' => $datos['telefono'] ?? null,
        ]);

        return redirect()->route('voluntarios.index')
            ->with('success', 'Voluntario registrado correctamente');
    }

    public function index()
    {
        $voluntarios = Voluntario::with(['area', 'persona'])
            ->orderBy('nombre')
            ->orderBy('apellido')
            ->get();

        $areas = Area::orderBy('nombre')->get();

        return view('admin.voluntarios_lista', compact('voluntarios', 'areas'));
    }

    public function edit($id)
    {
        $voluntario = Voluntario::with('persona')->findOrFail($id);
        $areas = Area::orderBy('nombre')->get();

        return view('admin.voluntarios_editar', compact('voluntario', 'areas'));
    }

 
public function update(Request $request, $id)
{
    $nombre = 'regex:/^[\p{L}\p{M}]+(?:[ -][\p{L}\p{M}]+)*$/u';

    $datos = $request->validate([
        'nombre' => ['required', 'string', 'min:3', 'max:80', $nombre],
        'descripcion' => 'nullable|string|max:220',
        'area_id' => 'nullable|exists:areas,id',
        'telefono' => 'nullable|digits:8',
        'experiencia' => 'required|integer|between:1,5',
        'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'disponible' => 'required|boolean',
    ], [
        'nombre.required' => 'El nombre completo es obligatorio.',
        'nombre.regex' => 'El nombre solo puede contener letras, tildes, espacios y guiones.',
        'telefono.digits' => 'El teléfono debe contener exactamente 8 números.',
        'experiencia.between' => 'El nivel de experiencia debe estar entre 1 y 5.',
        'foto.image' => 'El archivo seleccionado debe ser una imagen.',
        'foto.mimes' => 'La fotografía debe estar en formato JPG, JPEG, PNG o WEBP.',
        'foto.max' => 'La fotografía no puede superar los 2 MB.',
        'disponible.boolean' => 'Selecciona una opción válida de disponibilidad.',
    ]);

    $partes = preg_split('/\s+/', trim($datos['nombre']), 2);
    $nombreVoluntario = $partes[0] ?? trim($datos['nombre']);
    $apellido = $partes[1] ?? 'No especificado';

    $voluntario = Voluntario::with('persona')->findOrFail($id);
    $fotoAnterior = $voluntario->foto;
    $nuevaFoto = null;

    $actualizacion = [
        'nombre' => $nombreVoluntario,
        'apellido' => $apellido,
        'descripcion' => $datos['descripcion'] ?? null,
        'area_id' => $datos['area_id'] ?? null,
        'telefono' => $datos['telefono'] ?? null,
        'experiencia' => $datos['experiencia'],
        'disponible' => $datos['disponible'],
    ];

    if ($request->hasFile('foto')) {
        $nuevaFoto = $request->file('foto')->store('voluntarios', 'public');

        if (!$nuevaFoto) {
            return back()
                ->withErrors(['foto' => 'No se pudo guardar la fotografía.'])
                ->withInput();
        }

        $actualizacion['foto'] = $nuevaFoto;
    }

    \Illuminate\Support\Facades\DB::transaction(function () use (
        $voluntario,
        $actualizacion,
        $nombreVoluntario,
        $apellido,
        $datos
    ) {
        $voluntario->update($actualizacion);

        if ($voluntario->persona) {
            $voluntario->persona->update([
                'nombre' => trim($nombreVoluntario . ' ' . $apellido),
                'telefono' => $datos['telefono'] ?? null,
            ]);
        }
    });

    if (
        $nuevaFoto &&
        $fotoAnterior &&
        $fotoAnterior !== $nuevaFoto &&
        Storage::disk('public')->exists($fotoAnterior)
    ) {
        Storage::disk('public')->delete($fotoAnterior);
    }

    return redirect()->route('voluntarios.index')
        ->with('success', 'Voluntario actualizado correctamente.');
}


    public function destroy($id)
    {
        $voluntario = Voluntario::findOrFail($id);
        $voluntario->delete();

        return redirect()->route('voluntarios.index')
            ->with('success', 'Voluntario eliminado correctamente');
    }
}
