<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use App\Models\User;
use App\Models\Voluntario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PersonaController extends Controller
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
        if (auth()->user()->rol !== 'admin') {
            abort(403, 'Acceso restringido a personal administrativo.');
        }

        $nombre = 'regex:/^[\p{L}\p{M}]+(?:[ -][\p{L}\p{M}]+)*$/u';
        $direccion = 'regex:/^[\p{L}\p{M}\p{N} .,#()\/-]+$/u';

        $datos = $request->validate([
            'nombre' => ['required', 'string', 'min:3', 'max:255', $nombre],
            'identidad' => 'required|digits:13|unique:personas,identidad',
            'telefono' => 'required|digits:8',
            'correo' => 'required|email:rfc|max:255|unique:users,email',
            'direccion' => ['required', 'string', 'min:4', 'max:255', $direccion],
            'fecha_ingreso' => 'required|date',
            'tipo' => 'required|in:voluntario,admin',
            'usuario' => 'nullable|required_if:tipo,admin|string|min:4|max:20|regex:/^[A-Za-z0-9._-]+$/|unique:users,usuario',
            'password' => 'nullable|required_if:tipo,admin|string|min:8',
            'tipo_sanguineo' => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'areas' => 'nullable|array',
            'areas.*' => 'required|distinct|in:primeros_auxilios,rescate,logistica,comunicaciones,alimentacion,educacion,apoyo_psicologico,administracion',
            'contacto_nombre' => ['nullable', 'string', 'min:3', 'max:255', $nombre],
            'contacto_telefono' => 'nullable|digits:8',
            'contacto_parentesco' => ['nullable', 'string', 'max:80', $nombre],
            'segundo_contacto' => 'nullable|string|max:255',
        ], [
            'nombre.required' => 'El nombre completo es obligatorio.',
            'nombre.min' => 'El nombre debe tener al menos 3 caracteres.',
            'nombre.max' => 'El nombre no puede superar los 255 caracteres.',
            'nombre.regex' => 'El nombre solo puede contener letras, tildes, espacios y guiones.',
            'identidad.required' => 'El número de identidad es obligatorio.',
            'identidad.digits' => 'La identidad debe contener exactamente 13 números, sin guiones ni espacios.',
            'identidad.unique' => 'Ese número de identidad ya está registrado.',
            'telefono.required' => 'El teléfono es obligatorio.',
            'telefono.digits' => 'El teléfono debe contener exactamente 8 números, sin letras ni signos.',
            'correo.required' => 'El correo electrónico es obligatorio.',
            'correo.email' => 'Ingresa un correo electrónico válido.',
            'correo.unique' => 'Ese correo electrónico ya está registrado.',
            'direccion.required' => 'La dirección es obligatoria.',
            'direccion.regex' => 'La dirección contiene caracteres no permitidos.',
            'fecha_ingreso.required' => 'La fecha de ingreso es obligatoria.',
            'tipo.required' => 'Selecciona el tipo de persona.',
            'tipo.in' => 'El tipo seleccionado no es válido.',
            'usuario.required_if' => 'El usuario es obligatorio para el rol de personal.',
            'usuario.unique' => 'Ese nombre de usuario ya está registrado.',
            'password.required_if' => 'La contraseña es obligatoria para el rol de personal.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'areas.*.distinct' => 'No repitas una misma área de preparación.',
            'contacto_nombre.regex' => 'El nombre del contacto solo puede contener letras, tildes, espacios y guiones.',
            'contacto_telefono.digits' => 'El teléfono de emergencia debe contener exactamente 8 números.',
            'contacto_parentesco.regex' => 'El parentesco solo puede contener letras, tildes, espacios y guiones.',
        ]);

        DB::transaction(function () use ($datos) {
            $persona = Persona::create($datos);

            $user = null;
            if (!empty($datos['usuario']) && !empty($datos['password'])) {
                $user = User::create([
                    'name' => $datos['nombre'],
                    'usuario' => $datos['usuario'],
                    'email' => $datos['correo'],
                    'password' => $datos['password'],
                    'rol' => $datos['tipo'],
                ]);
            }

            if ($datos['tipo'] === 'voluntario') {
                $partesNombre = preg_split('/\s+/', trim($persona->nombre), 2);
                $nombreVoluntario = $partesNombre[0];
                $apellidoVoluntario = $partesNombre[1] ?? 'No especificado';

                Voluntario::create([
                    'user_id' => $user?->id,
                    'nombre' => $nombreVoluntario,
                    'apellido' => $apellidoVoluntario,
                    'telefono' => $persona->telefono,
                    'persona_id' => $persona->id,
                ]);
            }
        });

        return back()->with('success', 'Persona registrada correctamente.');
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