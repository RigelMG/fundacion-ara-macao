<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Voluntario;

class CarnetController extends Controller
{
    public function index(Request $request)
    {
        $voluntarios = Voluntario::orderBy('nombre')->get();

        $voluntario = $request->filled('voluntario')
            ? Voluntario::find($request->voluntario)
            : $voluntarios->first();

        $codigo = null;
        $datosQr = null;

        if ($voluntario) {
            $codigo = 'ARA-' . str_pad($voluntario->id, 5, '0', STR_PAD_LEFT);
            $datosQr = route('inicio.publico');
        }

        return view('admin.carnet', compact('voluntarios', 'voluntario', 'codigo', 'datosQr'));
    }

    public function subirFoto(Request $request, $id)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'foto.required' => 'Seleccione una imagen.',
            'foto.image'    => 'El archivo debe ser una imagen.',
            'foto.mimes'    => 'Solo se permiten imágenes JPG, PNG o WEBP.',
            'foto.max'      => 'La imagen no puede pesar más de 2 MB.',
        ]);

        $voluntario = Voluntario::findOrFail($id);

        if ($voluntario->foto) {
            Storage::disk('public')->delete($voluntario->foto);
        }

        $voluntario->foto = $request->file('foto')->store('voluntarios', 'public');
        $voluntario->save();

        return redirect()->route('carnet.index', ['voluntario' => $voluntario->id])
            ->with('success', 'Foto guardada correctamente');
    }

    public function quitarFoto($id)
    {
        $voluntario = Voluntario::findOrFail($id);

        if ($voluntario->foto) {
            Storage::disk('public')->delete($voluntario->foto);
            $voluntario->foto = null;
            $voluntario->save();
        }

        return redirect()->route('carnet.index', ['voluntario' => $voluntario->id])
            ->with('success', 'Foto eliminada');
    }
}