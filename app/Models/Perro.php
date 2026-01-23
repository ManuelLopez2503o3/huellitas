<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perro extends Model
{
    use HasFactory;

    protected $table = 'mascotas';

    protected $fillable = [
        'nombre',
        'descripcion',
        'imagen',
        'tamano',
        'direccion',
        'user_id',
        'estatus',
        'lat',   // Agregado para guardar latitud
        'lng',   // Agregado para guardar longitud
    ];

    public $timestamps = false;

    // Accesor para devolver la imagen en base64 lista para <img>
    public function getImagenBase64Attribute()
    {
        if (!$this->imagen) {
            return null;
        }

        // Si es recurso, convertir a string
        if (is_resource($this->imagen)) {
            $contenido = stream_get_contents($this->imagen);
            rewind($this->imagen); // resetear puntero
        } else {
            $contenido = $this->imagen; // ya es string
        }

        return base64_encode($contenido);
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'user_id', 'id_usuario');
    }

    public function adopciones()
    {
        return $this->hasMany(Adopcion::class, 'mascota_id', 'id');
    }
    
}
