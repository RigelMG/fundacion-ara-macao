<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    protected $fillable = [
        'nombre',
        'identidad',
        'telefono',
        'correo',
        'direccion',
        'fecha_ingreso',
        'genero',
        'fecha_nacimiento',
        'tipo',
        'areas',
        'contacto_nombre',
        'contacto_telefono',
        'contacto_parentesco',
        'segundo_contacto',
        'tipo_sanguineo',
    ];

    protected $casts = [
        'areas' => 'array',
        'fecha_nacimiento' => 'date',
    ];

    public function voluntario()
    {
        return $this->hasOne(Voluntario::class);
    }
}
