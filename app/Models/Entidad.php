<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entidad extends Model
{
    protected $table = 'entidades';

    protected $fillable = [
        'nombre',
        'tipo',
        'telefono',
        'email',
        'direccion',
        'logo',
        'estatus',
    ];

    protected $casts = [
        'estatus' => 'boolean', 
    ];
}
