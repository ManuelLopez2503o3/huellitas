<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Perro;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PerrosController extends Controller
{
    // Mostrar perfil del usuario con sus perros
    public function index()
    {
        $usuario = Auth::guard('usuario')->user();
        $perros = Perro::where('user_id', $usuario->id_usuario)->get(); // solo sus perros

        return view('perfil', compact('usuario', 'perros'));
    }

    // Guardar nuevo perro
    public function store(Request $request)
    {
        // Validación de datos
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'imagen' => 'required|image',
            'tamano' => 'required|in:pequeño,mediano,grande',
            'direccion' => 'required|string|max:255',
            'lat' => 'required|numeric',   // Validar latitud
            'lng' => 'required|numeric',   // Validar longitud
        ]);

        $usuario = Auth::guard('usuario')->user();

        // Convertir la imagen a Base64 con el encabezado completo
        $imagen = file_get_contents($request->file('imagen')->getRealPath());
        $extension = $request->file('imagen')->extension();
        $imagenBase64 = 'data:image/' . $extension . ';base64,' . base64_encode($imagen);

        // Asignar valores predeterminados a lat y lng si son NULL
        $lat = $request->lat ?? 0;  // Si lat es NULL, asigna 0
        $lng = $request->lng ?? 0;  // Si lng es NULL, asigna 0

        // Crear un nuevo perro
        Perro::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'imagen' => $imagenBase64,  // ahora es texto base64
            'tamano' => $request->tamano,
            'direccion' => $request->direccion,
            'lat' => $lat,    // Guardar latitud
            'lng' => $lng,    // Guardar longitud
            'user_id' => $usuario->id_usuario,
            'estatus' => 'disponible',
        ]);

        return redirect()->back()->with('success', 'Perro agregado correctamente');
    }

    // Actualizar perro
    public function update(Request $request, $id)
    {
        $usuario = Auth::guard('usuario')->user();
        
        // Buscar el perro del usuario
        $perro = Perro::where('id', $id)
                      ->where('user_id', $usuario->id_usuario)
                      ->firstOrFail();
        
        // Validación de los datos
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'tamano' => 'required|in:pequeño,mediano,grande',
            'direccion' => 'required|string|max:255',
        ]);
        
        if ($request->hasFile('imagen')) {
            $imagen = file_get_contents($request->file('imagen')->getRealPath());
            $extension = $request->file('imagen')->extension();
            $perro->imagen = 'data:image/' . $extension . ';base64,' . base64_encode($imagen);
        }
        
        // Actualizar los demás campos
        $perro->nombre = $request->nombre;
        $perro->descripcion = $request->descripcion;
        $perro->tamano = $request->tamano;
        $perro->direccion = $request->direccion;

        // Asignar valores predeterminados a lat y lng si son NULL
        $perro->lat = $request->lat ?? 0;  // Si lat es NULL, asigna 0
        $perro->lng = $request->lng ?? 0;  // Si lng es NULL, asigna 0

        $perro->save();
        
        return redirect()->back()->with('success', 'Perro actualizado correctamente');
    }

    // Eliminar perro
    public function destroy($id)
    {
        $usuario = Auth::guard('usuario')->user();

        // Solo eliminar perro del usuario logueado
        $perro = Perro::where('id', $id)
                      ->where('user_id', $usuario->id_usuario)
                      ->firstOrFail();

        // No usar Storage, solo eliminar el registro
        $perro->delete();

        return redirect()->back()->with('success', 'Perro eliminado correctamente');
    }

    // Cambiar el estado de un perro
    public function cambiarEstatus(Request $request, $id)
    {
        $usuario = Auth::guard('usuario')->user();

        // Solo permitir cambiar el estado si el perro pertenece al usuario logueado
        $perro = Perro::where('id', $id)
                      ->where('user_id', $usuario->id_usuario)
                      ->firstOrFail();

        // Validar que el estatus sea correcto
        $request->validate([
            'estatus' => 'required|in:disponible,adoptado',
        ]);

        $perro->estatus = $request->estatus;
        $perro->save();

        return redirect()->back()->with('success', 'El estado del perro se actualizó correctamente.');
    }
}
