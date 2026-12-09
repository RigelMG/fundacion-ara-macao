<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventario;
use App\Models\Voluntario;

class InventarioController extends Controller
{
    public function index()
    {
        $inventarios = Inventario::with('voluntario')
            ->orderBy('created_at', 'desc')
            ->get();

        $voluntarios = Voluntario::orderBy('nombre')->get();

        return view('admin.inventario', compact('inventarios', 'voluntarios'));
    }

    public function store(Request $request)
    {
        $textoArticulo = 'regex:/^[\p{L}\p{M}\p{N} .,&()+:;\/-]+$/u';
        $textoUbicacion = 'regex:/^[\p{L}\p{M}\p{N} .,#()\/-]+$/u';

        $datos = $request->validate([
            'articulo' => ['required', 'string', 'min:2', 'max:150', $textoArticulo],
            'categoria' => 'required|in:Herramienta,Equipo,Primeros auxilios,Comunicación,Otro',
            'cantidad' => 'required|integer|min:1|max:1000000',
            'estado' => 'required|in:Bueno,Regular,Malo',
            'ubicacion' => ['required', 'string', 'min:2', 'max:150', $textoUbicacion],
            'voluntario_id' => 'nullable|integer|exists:voluntarios,id',
        ], [
            'articulo.required' => 'El nombre del artículo es obligatorio.',
            'articulo.min' => 'El nombre del artículo debe tener al menos 2 caracteres.',
            'articulo.max' => 'El nombre del artículo no puede superar los 150 caracteres.',
            'articulo.regex' => 'El nombre del artículo contiene caracteres no permitidos.',
            'categoria.required' => 'Selecciona una categoría.',
            'categoria.in' => 'Selecciona una categoría válida.',
            'cantidad.required' => 'La cantidad es obligatoria.',
            'cantidad.integer' => 'La cantidad debe ser un número entero.',
            'cantidad.min' => 'La cantidad debe ser como mínimo 1.',
            'estado.required' => 'Selecciona el estado del artículo.',
            'estado.in' => 'Selecciona un estado válido.',
            'ubicacion.required' => 'La ubicación es obligatoria.',
            'ubicacion.regex' => 'La ubicación contiene caracteres no permitidos.',
            'voluntario_id.exists' => 'El voluntario seleccionado no existe.',
        ]);

        Inventario::create([
            'articulo' => $datos['articulo'],
            'categoria' => $datos['categoria'],
            'cantidad' => $datos['cantidad'],
            'estado' => $datos['estado'],
            'ubicacion' => $datos['ubicacion'],
            'voluntario_id' => $datos['voluntario_id'] ?? null,
        ]);

        return redirect()->route('inventario.index')
            ->with('success', 'Artículo agregado al inventario');
    }

    public function destroy($id)
    {
        $item = Inventario::findOrFail($id);
        $item->delete();

        return redirect()->route('inventario.index')
            ->with('success', 'Artículo eliminado del inventario');
    }
}
