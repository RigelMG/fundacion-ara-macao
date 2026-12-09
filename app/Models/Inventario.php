<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventario extends Model
{
    protected $table = 'inventarios';

    protected $fillable = [
        'articulo',
        'categoria',
        'cantidad',
        'estado',
        'ubicacion',
        'voluntario_id'
    ];

    public function voluntario()
    {
        return $this->belongsTo(Voluntario::class);
    }
}