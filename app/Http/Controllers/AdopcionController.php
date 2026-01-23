<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Adopcion;
use App\Models\Mascota;
use Illuminate\Support\Facades\Auth;

class AdopcionController extends Controller
{
    /**
     * Muestra el formulario de adopción.
     */
    public function formAdoptar(Request $request)
    {
        // Obtener el usuario autenticado
        $usuario = Auth::guard('usuario')->user();

        // Obtener la mascota seleccionada si se pasa el ID
        $mascotaSeleccionada = null;
        if ($request->has('mascota_id')) {
            $mascotaSeleccionada = Mascota::find($request->mascota_id);
        }

        // Retornar la vista con los datos necesarios
        return view('formadoptar', compact('mascotaSeleccionada', 'usuario'));
    }

    /**
     * Procesa y guarda la solicitud de adopción.
     */
    public function store(Request $request)
    {
        $usuario = Auth::guard('usuario')->user();
    
        if (!$usuario) {
            return redirect()->route('login')->withErrors('Debes iniciar sesión para adoptar.');
        }
    
        $request->validate([
            'mascota_id' => 'required|exists:mascotas,id',
            'motivo_adopcion' => 'required|string',
            'experiencia_mascotas' => 'required|string',
            'espacio_hogar' => 'required|string',
            'cuidado_perro' => 'required|string',
            'condiciones_especiales' => 'nullable|string',
            'aceptar_terminos' => 'required|accepted',
        ]);
    
        // Crear una nueva adopción
        Adopcion::create([
            'usuario_id' => $usuario->id_usuario,
            'mascota_id' => $request->mascota_id,
            'nombre_adoptante' => $usuario->nombre,
            'email_adoptante' => $usuario->correo,
            'telefono_adoptante' => $usuario->numero_tel,
            'direccion_adoptante' => $usuario->direccion ?? '',
            'motivo_adopcion' => $request->motivo_adopcion,
            'experiencia_mascotas' => $request->experiencia_mascotas,
            'espacio_hogar' => $request->espacio_hogar,
            'cuidado_perro' => $request->cuidado_perro,
            'condiciones_especiales' => $request->condiciones_especiales,
            'estado' => 'pendiente',
        ]);
    
        return redirect()->route('adoptar')->with('success', 'Solicitud de adopción enviada correctamente.');
    }
}
