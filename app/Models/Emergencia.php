<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Emergencia extends Model
{
    protected $table = 'emergencias';

    protected $fillable = [
        'fecha',
        'tipo',
        'lugar',
        'personas_atendidas',
        'descripcion'
    ];

    public function voluntarios()
    {
        return $this->belongsToMany(
            Voluntario::class,
            'emergencia_voluntario',
            'emergencia_id',
            'voluntario_id'
        );
    }
}