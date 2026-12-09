<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Capacitacion extends Model
{
    protected $table = 'capacitaciones';

    protected $fillable = [
        'persona_id',
        'curso',
        'institucion',
        'fecha',
        'certificado',
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    public function notificaciones()
    {
        return $this->hasMany(Notificacion::class);
    }
}
