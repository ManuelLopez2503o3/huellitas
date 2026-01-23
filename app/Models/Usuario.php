<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';
    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'apellidos',
        'numero_tel',
        'correo',
        'contrasena',
        'imagen', // todavía lo mantenemos
    ];

    protected $hidden = [
        'contrasena',
        'remember_token',
    ];

    // Laravel usará este campo para autenticación
    public function getAuthPassword()
    {
        return $this->contrasena;
    }

    /**
     * Accesor para devolver la imagen optimizada.
     * Solo genera Base64 cuando se necesita en la vista.
     */
    public function getImagenBase64Attribute()
    {
        if (!$this->imagen) {
            return asset('images/default-user.png');
        }

        // Si ya es Base64 o URL, devolver tal cual
        if (str_starts_with($this->imagen, 'data:image') || str_starts_with($this->imagen, 'http')) {
            return $this->imagen;
        }

        // Solo convertir Base64 cuando se accede al accesor
        return 'data:image/jpeg;base64,' . $this->imagen;
    }
}