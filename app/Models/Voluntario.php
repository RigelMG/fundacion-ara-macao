<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voluntario extends Model
{
    protected $table = 'voluntarios';

    protected $fillable = [
        'user_id',
        'persona_id',
        'nombre',
        'apellido',
        'telefono',
        'foto',
        'descripcion',
        'experiencia',
        'area_id',
        'disponible',
    ];

    protected $casts = [
        'disponible' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    public function emergencias()
    {
        return $this->belongsToMany(
            Emergencia::class,
            'emergencia_voluntario',
            'voluntario_id',
            'emergencia_id'
        );
    }

    public function inventarios()
    {
        return $this->hasMany(Inventario::class);
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }
}
