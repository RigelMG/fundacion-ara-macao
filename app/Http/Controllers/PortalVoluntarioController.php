<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Persona;
use App\Models\Voluntario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
class PortalVoluntarioController extends Controller
{
 public function index()
{
    $voluntario = $this->perfilActual();

    $notificaciones = Auth::user()
        ->notificaciones()
        ->latest()
        ->get();

    return view('voluntarios.index', compact(
        'voluntario',
        'notificaciones'
    ));
}

    public function create()
    {
        if ($this->perfilActual()) {
            return redirect()->route('voluntario.inicio');
        }

        $areas = Area::orderBy('nombre')->get();

        return view('voluntarios.create', compact('areas'));
    }

    public function store(Request $request)
    {
        if ($this->perfilActual()) {
            return redirect()->route('voluntario.inicio');
        }

        $nombreValido = 'regex:/^[\p{L}\p{M}]+(?:[ -][\p{L}\p{M}]+)*$/u';

        $datos = $request->validate([
            'nombre' => ['required', 'string', 'min:3', 'max:80', $nombreValido],
            'descripcion' => 'nullable|string|max:220',
            'area_id' => 'required|integer|exists:areas,id',
            'telefono' => 'required|digits:8',
            'experiencia' => 'required|integer|between:1,5',
            'foto' => 'nullable|string|max:2048',
        ], [
            'nombre.required' => 'El nombre completo es obligatorio.',
            'nombre.regex' => 'El nombre solo puede contener letras, tildes, espacios y guiones.',
            'area_id.required' => 'Selecciona un área de voluntariado.',
            'area_id.exists' => 'Selecciona un área de voluntariado válida.',
            'telefono.digits' => 'El teléfono debe contener exactamente 8 números, sin letras ni signos.',
            'experiencia.between' => 'El nivel de experiencia debe estar entre 1 y 5.',
        ]);

        [$nombre, $apellido] = $this->separarNombre($datos['nombre']);

        Voluntario::create([
            'user_id' => Auth::id(),
            'nombre' => $nombre,
            'apellido' => $apellido,
            'descripcion' => $datos['descripcion'] ?? null,
            'area_id' => $datos['area_id'],
            'telefono' => $datos['telefono'],
            'experiencia' => $datos['experiencia'],
            'foto' => $datos['foto'] ?? null,
        ]);

        return redirect()->route('voluntario.datos')
            ->with('success', 'Perfil creado. Completa tus datos personales.');
    }

    public function edit()
    {
        $voluntario = $this->perfilActual();
        abort_unless($voluntario, 404, 'Todavía no has creado tu perfil.');

        $areas = Area::orderBy('nombre')->get();

        return view('voluntarios.edit', compact('voluntario', 'areas'));
    }

    public function update(Request $request)
    {
        $voluntario = $this->perfilActual();
        abort_unless($voluntario, 404, 'Todavía no has creado tu perfil.');

        $nombreValido = 'regex:/^[\p{L}\p{M}]+(?:[ -][\p{L}\p{M}]+)*$/u';

        $datos = $request->validate([
            'nombre' => ['required', 'string', 'min:3', 'max:80', $nombreValido],
            'descripcion' => 'nullable|string|max:220',
            'area_id' => 'required|integer|exists:areas,id',
            'telefono' => 'required|digits:8',
            'experiencia' => 'required|integer|between:1,5',
            'foto' => 'nullable|string|max:2048',
        ], [
            'nombre.required' => 'El nombre completo es obligatorio.',
            'nombre.regex' => 'El nombre solo puede contener letras, tildes, espacios y guiones.',
            'area_id.required' => 'Selecciona un área de voluntariado.',
            'area_id.exists' => 'Selecciona un área de voluntariado válida.',
            'telefono.digits' => 'El teléfono debe contener exactamente 8 números, sin letras ni signos.',
            'experiencia.between' => 'El nivel de experiencia debe estar entre 1 y 5.',
        ]);

        [$nombre, $apellido] = $this->separarNombre($datos['nombre']);

        $voluntario->update([
            'nombre' => $nombre,
            'apellido' => $apellido,
            'descripcion' => $datos['descripcion'] ?? null,
            'area_id' => $datos['area_id'],
            'telefono' => $datos['telefono'],
            'experiencia' => $datos['experiencia'],
            'foto' => $datos['foto'] ?? null,
        ]);

        if ($voluntario->persona) {
            $voluntario->persona->update([
                'nombre' => trim($nombre . ' ' . $apellido),
                'telefono' => $datos['telefono'],
            ]);
        }

        return redirect()->route('voluntario.inicio')
            ->with('success', 'Tu perfil fue actualizado correctamente.');
    }

   public function datosPersonales()
{
    $voluntario = $this->perfilActual();
    $persona = $voluntario?->persona;
    return view('voluntarios.registra_voluntario', compact(
        'voluntario',
        'persona'
    ));
}

 

public function guardarDatosPersonales(Request $request)
{
    $voluntario = $this->perfilActual();
    $personaExistente = $voluntario?->persona;

    $nombreValido = 'regex:/^[\p{L}\p{M}]+(?:[ -][\p{L}\p{M}]+)*$/u';
    $direccionValida = 'regex:/^[\p{L}\p{M}\p{N} .,#()\/-]+$/u';

    $datos = $request->validate([
        'nombre' => ['required', 'string', 'min:3', 'max:255', $nombreValido],

        'identidad' => $personaExistente
            ? ['required', 'digits:13', Rule::unique('personas', 'identidad')->ignore($personaExistente->id)]
            : 'required|digits:13|unique:personas,identidad',

        'telefono' => 'required|digits:8',
        'correo' => 'required|email:rfc|max:255',

        'direccion' => ['required', 'string', 'min:4', 'max:255', $direccionValida],

        'ingreso' => 'required|date',
        'genero' => 'required|in:Masculino,Femenino,Otro',
        'fecha_nacimiento' => 'required|date|before:today',

        'areas' => 'required|array|min:1',
        'areas.*' => 'required|distinct|in:primeros_auxilios,rescate,logistica,comunicaciones,alimentacion,educacion,apoyo_psicologico,administracion',

        'tipo_sanguineo' => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',

        'contacto_nombre' => ['required', 'string', 'min:3', 'max:255', $nombreValido],
        'contacto_telefono' => 'required|digits:8',
        'parentesco' => ['required', 'string', 'min:2', 'max:50', $nombreValido],
        'segundo_contacto' => 'nullable|string|max:255',

        'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

    ], [
        'nombre.required' => 'El nombre completo es obligatorio.',
        'nombre.regex' => 'El nombre solo puede contener letras, tildes, espacios y guiones.',

        'identidad.required' => 'El número de identidad es obligatorio.',
        'identidad.digits' => 'La identidad debe contener exactamente 13 números, sin guiones ni espacios.',
        'identidad.unique' => 'Ese número de identidad ya está registrado.',

        'telefono.required' => 'El teléfono es obligatorio.',
        'telefono.digits' => 'El teléfono debe contener exactamente 8 números, sin letras ni signos.',

        'correo.required' => 'El correo electrónico es obligatorio.',
        'correo.email' => 'Ingresa un correo electrónico válido.',

        'direccion.required' => 'La dirección es obligatoria.',
        'direccion.regex' => 'La dirección contiene caracteres no permitidos.',

        'ingreso.required' => 'La fecha de ingreso es obligatoria.',

        'genero.required' => 'Selecciona tu género.',
        'genero.in' => 'Selecciona una opción de género válida.',

        'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria.',
        'fecha_nacimiento.date' => 'Ingresa una fecha de nacimiento válida.',
        'fecha_nacimiento.before' => 'La fecha de nacimiento debe ser anterior a hoy.',

        'areas.required' => 'Selecciona al menos un área de preparación.',
        'areas.*.distinct' => 'No repitas una misma área de preparación.',

        'contacto_nombre.required' => 'El nombre del contacto de emergencia es obligatorio.',
        'contacto_telefono.required' => 'El teléfono del contacto de emergencia es obligatorio.',
        'parentesco.required' => 'Indica el parentesco del contacto de emergencia.',

        'contacto_nombre.regex' => 'El nombre del contacto solo puede contener letras, tildes, espacios y guiones.',
        'contacto_telefono.digits' => 'El teléfono de emergencia debe contener exactamente 8 números.',
        'parentesco.regex' => 'El parentesco solo puede contener letras, tildes, espacios y guiones.',

        'foto.image' => 'El archivo debe ser una imagen.',
        'foto.mimes' => 'Solo se permiten fotografías JPG, JPEG, PNG o WEBP.',
        'foto.max' => 'La fotografía no puede superar los 2 MB.',
    ]);

    $fotoAnterior = $voluntario?->foto;
    $rutaFotoNueva = null;

    if ($request->hasFile('foto')) {
        $rutaFotoNueva = $request->file('foto')
            ->store('voluntarios', 'public');
    }

    DB::transaction(function () use ($datos, $voluntario, $personaExistente, $rutaFotoNueva) {

        $datosPersona = [
            'nombre' => $datos['nombre'],
            'identidad' => $datos['identidad'],
            'telefono' => $datos['telefono'],
            'correo' => $datos['correo'],
            'direccion' => $datos['direccion'],
            'fecha_ingreso' => $datos['ingreso'],

            'genero' => $datos['genero'],
            'fecha_nacimiento' => $datos['fecha_nacimiento'],

            'tipo' => $personaExistente?->tipo ?? 'voluntario',
            'areas' => $datos['areas'],
            'tipo_sanguineo' => $datos['tipo_sanguineo'] ?? null,

            'contacto_nombre' => $datos['contacto_nombre'],
            'contacto_telefono' => $datos['contacto_telefono'],
            'contacto_parentesco' => $datos['parentesco'],
            'segundo_contacto' => $datos['segundo_contacto'] ?? null,
        ];

        if ($personaExistente) {
            $personaExistente->update($datosPersona);
            $persona = $personaExistente;
        } else {
            $persona = Persona::create($datosPersona);
        }

        [$nombre, $apellido] = $this->separarNombre($datos['nombre']);

        if (!$voluntario) {
            $voluntario = new Voluntario();
            $voluntario->user_id = Auth::id();
            $voluntario->experiencia = 2;
        }

        $voluntario->persona_id = $persona->id;
        $voluntario->nombre = $nombre;
        $voluntario->apellido = $apellido;
        $voluntario->telefono = $datos['telefono'];

        if ($rutaFotoNueva) {
            $voluntario->foto = $rutaFotoNueva;
        }

        $voluntario->save();
    });

    if ($rutaFotoNueva && $fotoAnterior && $fotoAnterior !== $rutaFotoNueva) {
        Storage::disk('public')->delete($fotoAnterior);
    }

    return redirect()->route('voluntario.inicio')
        ->with('success', 'Tus datos personales se guardaron correctamente.');
}

    private function perfilActual(): ?Voluntario
    {
        $user = Auth::user();

        $actual = $user->voluntario()->with(['area', 'persona'])->first();
        if ($actual) {
            return $actual;
        }

        $personas = Persona::where('correo', $user->email)
            ->where('nombre', $user->name)
            ->get();

        if ($personas->count() !== 1) {
            return null;
        }

        $persona = $personas->first();
        [$nombre, $apellido] = $this->separarNombre($persona->nombre);

        $coincidencias = Voluntario::whereNull('user_id')
            ->where('nombre', $nombre)
            ->where('apellido', $apellido)
            ->where('telefono', $persona->telefono)
            ->get();

        if ($coincidencias->count() !== 1) {
            return null;
        }

        $actual = $coincidencias->first();
        $actual->user_id = $user->id;
        $actual->persona_id = $persona->id;
        $actual->save();

        return $actual->load(['area', 'persona']);
    }

    private function separarNombre(string $nombreCompleto): array
    {
        $partes = preg_split('/\s+/', trim($nombreCompleto), 2);

        return [
            $partes[0] ?? trim($nombreCompleto),
            $partes[1] ?? 'No especificado',
        ];
    }
}
