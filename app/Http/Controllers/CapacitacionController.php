<?php

namespace App\Http\Controllers;

use App\Models\Capacitacion;
use App\Models\Notificacion;
use App\Models\Voluntario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CapacitacionController extends Controller
{
    public function index()
    {
        //
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $textoCatalogo = 'regex:/^[\p{L}\p{M}\p{N} .,&()+:;\/-]+$/u';

        $datos = $request->validate([
            'persona_id' => 'required|integer|exists:personas,id',
            'curso' => ['required', 'string', 'min:2', 'max:150', $textoCatalogo],
            'institucion' => ['required', 'string', 'min:2', 'max:150', $textoCatalogo],
            'fecha' => 'required|date',
            'certificado' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ], [
            'persona_id.required' => 'Selecciona una persona.',
            'persona_id.exists' => 'Selecciona una persona registrada.',
            'curso.required' => 'El nombre del curso es obligatorio.',
            'curso.min' => 'El nombre del curso debe tener al menos 2 caracteres.',
            'curso.max' => 'El nombre del curso no puede superar los 150 caracteres.',
            'curso.regex' => 'El nombre del curso contiene caracteres no permitidos.',
            'institucion.required' => 'El nombre de la institución es obligatorio.',
            'institucion.min' => 'El nombre de la institución debe tener al menos 2 caracteres.',
            'institucion.max' => 'El nombre de la institución no puede superar los 150 caracteres.',
            'institucion.regex' => 'El nombre de la institución contiene caracteres no permitidos.',
            'certificado.mimes' => 'El certificado debe ser PDF, JPG o PNG.',
            'certificado.max' => 'El certificado no puede superar los 5 MB.',
            'certificado.file' => 'El certificado seleccionado no es un archivo válido.',
        ]);

        if ($request->hasFile('certificado')) {
            $datos['certificado'] = $request->file('certificado')
                ->store('certificados', 'public');
        }

        $notificacionEnviada = DB::transaction(function () use ($datos) {
            $capacitacion = Capacitacion::create($datos);

            $voluntario = Voluntario::query()
                ->where('persona_id', $capacitacion->persona_id)
                ->whereNotNull('user_id')
                ->first();

            if (!$voluntario) {
                return false;
            }

            Notificacion::create([
                'user_id' => $voluntario->user_id,
                'capacitacion_id' => $capacitacion->id,
                'leida' => false,
            ]);

            return true;
        });

        $mensaje = $notificacionEnviada
            ? 'Capacitacion registrada y notificacion enviada al voluntario.'
            : 'Capacitacion registrada. La persona no tiene una cuenta de voluntario vinculada, por lo que no se envio una notificacion.';

        return redirect()
            ->route('admin.capacitaciones')
            ->with('success', $mensaje);
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}
