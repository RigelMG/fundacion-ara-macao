<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class RegistroController extends Controller
{
    public function store(Request $request)
    {
        $datos = $request->validate([
            'name' => [
                'required', 'string', 'min:3', 'max:100',
                'regex:/^[\p{L}\p{M}]+(?:[ -][\p{L}\p{M}]+)*$/u',
            ],
            'usuario' => [
                'required', 'string', 'min:4', 'max:20',
                'regex:/^[A-Za-z0-9._-]+$/',
                'unique:users,usuario',
            ],
            'email' => 'required|email:rfc|max:255|unique:users,email',
            'password' => [
                'required', 'string', 'min:8', 'confirmed',
                'regex:/^\p{Lu}(?=.*\p{Ll})(?=.*\d)(?=.*[^\p{L}\p{N}\s]).{7,}$/u',
            ],
        ], [
            'name.required' => 'El nombre completo es obligatorio.',
            'name.min' => 'El nombre debe tener al menos 3 caracteres.',
            'name.regex' => 'El nombre solo puede contener letras, tildes, espacios y guiones.',
            'name.max' => 'El nombre no puede superar los 100 caracteres.',
            'usuario.required' => 'El nombre de usuario es obligatorio.',
            'usuario.min' => 'El usuario debe tener al menos 4 caracteres.',
            'usuario.max' => 'El usuario no puede superar los 20 caracteres.',
            'usuario.regex' => 'El usuario solo puede contener letras sin tilde, números, puntos, guiones y guiones bajos.',
            'usuario.unique' => 'Ese nombre de usuario ya está registrado.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'email.max' => 'El correo no puede superar los 255 caracteres.',
            'email.unique' => 'Ese correo electrónico ya está registrado.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'La confirmación de contraseña no coincide.',
            'password.regex' => 'La contraseña debe comenzar con mayúscula e incluir minúscula, número y símbolo especial.',
        ]);

        User::create([
            'name' => $datos['name'],
            'usuario' => $datos['usuario'],
            'email' => $datos['email'],
            'password' => $datos['password'],
            'rol' => 'voluntario',
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Cuenta creada correctamente. Ya puedes iniciar sesión.');
    }
}
