<?php
 namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Perro;  // Modelo de mascotas
use App\Models\Usuario;  // Modelo de usuarios
use Illuminate\Http\Request;

class MascotaAdminController extends Controller
{
    // Mostrar todas las mascotas
    public function index()
    {
        $mascotas = Perro::orderBy('created_at', 'desc')->get();
        return view('dashboard.Mascotas', compact('mascotas'));
    }

    // Guardar una nueva mascota
    public function store(Request $request)
    {
        $request->validate([
            'nombre'    => 'required|string|max:150',
            'descripcion' => 'required|string|max:255',
            'tamano'    => 'required|string|in:pequeño,mediano,grande',
            'direccion' => 'nullable|string|max:255',
            'estatus'   => 'nullable|boolean',
            'imagen'    => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048', // Imagen (opcional)
        ]);

        $mascota = new Perro();
        $mascota->nombre      = $request->nombre;
        $mascota->descripcion = $request->descripcion;
        $mascota->tamano      = $request->tamano;
        $mascota->direccion   = $request->direccion;
        $mascota->estatus     = $request->boolean('estatus', true);

        // Guardar imagen como Base64
        if ($request->hasFile('imagen')) {
            $image     = $request->file('imagen');
            $extension = $image->getClientOriginalExtension();
            $data      = file_get_contents($image->getRealPath());
            $base64    = 'data:image/' . $extension . ';base64,' . base64_encode($data);

            $mascota->imagen = $base64;
        }

        $mascota->save();

        return redirect()
            ->route('admin.mascotas')
            ->with('success', 'Mascota agregada con éxito');
    }

    // Actualizar una mascota existente
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre'    => 'required|string|max:150',
            'descripcion' => 'required|string|max:255',
            'tamano'    => 'required|string|in:pequeño,mediano,grande',
            'direccion' => 'nullable|string|max:255',
            'estatus'   => 'nullable|boolean',
            'imagen'    => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048', // Imagen (opcional)
        ]);

        $mascota = Perro::findOrFail($id);
        $mascota->nombre      = $request->nombre;
        $mascota->descripcion = $request->descripcion;
        $mascota->tamano      = $request->tamano;
        $mascota->direccion   = $request->direccion;
        $mascota->estatus     = $request->boolean('estatus', true);

        // Si sube una nueva imagen, reemplazamos el base64
        if ($request->hasFile('imagen')) {
            $image     = $request->file('imagen');
            $extension = $image->getClientOriginalExtension();
            $data      = file_get_contents($image->getRealPath());
            $base64    = 'data:image/' . $extension . ';base64,' . base64_encode($data);

            $mascota->imagen = $base64;
        }

        $mascota->save();

        return redirect()
            ->route('admin.mascotas')
            ->with('success', 'Mascota actualizada con éxito');
    }

    // Eliminar una mascota
     public function destroy($id)
{
    $mascota = Perro::findOrFail($id);
    $mascota->delete();

    return redirect()
        ->route('admin.mascotas') // Esta es la ruta correcta
        ->with('success', 'Mascota eliminada con éxito');
}

}
