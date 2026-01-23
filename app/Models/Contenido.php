<?php

 namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contenido extends Model
{
    use HasFactory;

    // Especificar las columnas que pueden ser asignadas masivamente
    protected $fillable = [
        'titulo',
        'informacion',
        'img',  // Para almacenar la URL o nombre de la imagen
    ];
}

