<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mascota;

class MascotaController extends Controller
{
    public function index(Request $request)
    {
        $filtro = $request->input('filtro');

        if ($filtro) {
            $mascotas = Mascota::where('tamano', $filtro)
                ->with('usuario')
                ->get();
        } else {
            $mascotas = Mascota::with('usuario')->get();
        }

        return view('adoptar', compact('mascotas'));
    }

    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
        if (!auth('usuario')->check()) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para agregar una mascota.');
        }

        $validatedData = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string|max:1000',
            'imagen' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'tamano' => 'required|in:pequeño,mediano,grande',
            'lat' => 'nullable|numeric',   // Validación de latitud
            'lng' => 'nullable|numeric',   // Validación de longitud
        ]);

        $imagenPath = $request->file('imagen')->store('images', 'public');

        Mascota::create([
            'nombre' => $validatedData['nombre'],
            'descripcion' => $validatedData['descripcion'],
            'imagen' => $imagenPath,
            'tamano' => $validatedData['tamano'],
            'user_id' => auth('usuario')->user()->id,
            'lat' => $request->lat,    // Guardar latitud
            'lng' => $request->lng,    // Guardar longitud
        ]);

        return redirect()->route('adoptar')->with('success', '¡Mascota agregada exitosamente!');
    }
}
