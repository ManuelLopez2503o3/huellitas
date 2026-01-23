<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mascota extends Model
{
    protected $table = 'mascotas';

    protected $fillable = [
        'nombre',
        'descripcion',
        'imagen',
        'tamano',
        'user_id',
        'lat',  // Agregado
        'lng',  // Agregado
    ];

    public function usuario()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'user_id', 'id_usuario');
    }
}
