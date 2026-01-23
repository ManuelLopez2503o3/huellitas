<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Entidad;
use Illuminate\Http\Request;

class EntidadAdminController extends Controller
{
    // Método para mostrar todas las entidades y contar las activas/inactivas
    public function index()
    {
        // Contar las entidades activas e inactivas
        $activos = Entidad::where('estatus', true)->count(); // Número de entidades activas
        $inactivos = Entidad::where('estatus', false)->count(); // Número de entidades inactivas

        // Obtener todas las entidades (ordenadas por fecha de creación)
        $entidades = Entidad::orderBy('created_at', 'desc')->get();

        // Pasar los datos a la vista
        return view('dashboard.entidades', compact('entidades', 'activos', 'inactivos'));
    }

    // Método para almacenar una nueva entidad
    public function store(Request $request)
    {
        $request->validate([
            'nombre'    => 'required|string|max:150',
            'tipo'      => 'required|string|max:50',
            'telefono'  => 'nullable|string|max:30',
            'email'     => 'nullable|email|max:150',
            'direccion' => 'nullable|string|max:255',
            'logo'      => 'nullable|image|mimes:jpg,jpeg,png,gif,webp',
            'estatus'   => 'nullable|boolean',
        ]);

        $entidad = new Entidad();
        $entidad->nombre    = $request->nombre;
        $entidad->tipo      = $request->tipo;
        $entidad->telefono  = $request->telefono;
        $entidad->email     = $request->email;
        $entidad->direccion = $request->direccion;
        $entidad->estatus   = $request->boolean('estatus', true);

        // Guardar logo como BASE64
        if ($request->hasFile('logo')) {
            $image     = $request->file('logo');
            $extension = $image->getClientOriginalExtension();
            $data      = file_get_contents($image->getRealPath());
            $base64    = 'data:image/' . $extension . ';base64,' . base64_encode($data);

            $entidad->logo = $base64;
        }

        $entidad->save();

        return redirect()
            ->route('admin.entidades.index')
            ->with('success', 'Entidad creada con éxito');
    }

    // Método para actualizar una entidad existente
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre'    => 'required|string|max:150',
            'tipo'      => 'required|string|max:50',
            'telefono'  => 'nullable|string|max:30',
            'email'     => 'nullable|email|max:150',
            'direccion' => 'nullable|string|max:255',
            'logo'      => 'nullable|image|mimes:jpg,jpeg,png,gif,webp',
            'estatus'   => 'nullable|boolean',
        ]);

        $entidad = Entidad::findOrFail($id);
        $entidad->nombre    = $request->nombre;
        $entidad->tipo      = $request->tipo;
        $entidad->telefono  = $request->telefono;
        $entidad->email     = $request->email;
        $entidad->direccion = $request->direccion;
        $entidad->estatus   = $request->boolean('estatus', true);

        // Si sube un nuevo logo, reemplazamos el base64
        if ($request->hasFile('logo')) {
            $image     = $request->file('logo');
            $extension = $image->getClientOriginalExtension();
            $data      = file_get_contents($image->getRealPath());
            $base64    = 'data:image/' . $extension . ';base64,' . base64_encode($data);

            $entidad->logo = $base64;
        }

        $entidad->save();

        return redirect()
            ->route('admin.entidades.index')
            ->with('success', 'Entidad actualizada con éxito');
    }

    // Método para eliminar una entidad
    public function destroy($id)
    {
        $entidad = Entidad::findOrFail($id);
        $entidad->delete();

        return redirect()
            ->route('admin.entidades.index')
            ->with('success', 'Entidad eliminada con éxito');
    }
}
