<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Adopcion extends Model
{
    use HasFactory;

    protected $table = 'adopciones';

    protected $primaryKey = 'id';

    protected $fillable = [
        'usuario_id',
        'mascota_id',
        'nombre_adoptante',
        'email_adoptante',
        'telefono_adoptante',
        'direccion_adoptante',
        'motivo_adopcion',
        'experiencia_mascotas',
        'espacio_hogar',
        'cuidado_perro',
        'condiciones_especiales',
        'estado'
    ];

    // Relaciones
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function mascota()
    {
        return $this->belongsTo(Mascota::class, 'mascota_id');
    }
}
