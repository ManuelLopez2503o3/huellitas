<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contenido;
use Illuminate\Http\Request;

class ContenidoAdminController extends Controller
{
    /**
     * LISTAR (vista del ADMIN)
     * Ruta: admin/contenido  ->  nombre: admin.contenido.index
     */
    public function index()
    {
        // Trae todo ordenado del más nuevo al más viejo
        $contenidos = Contenido::orderBy('created_at', 'desc')->get();

        return view('dashboard.contenido', compact('contenidos'));
    }

    /**
     * GUARDAR (CREAR) CONTENIDO DESDE EL ADMIN
     */
    public function store(Request $request)
    {
        $request->validate([
            'titulo'      => 'required|max:255',
            'informacion' => 'required',
            'img'         => 'nullable|image|mimes:jpg,png,jpeg,gif',
        ]);

        $contenido = new Contenido();
        $contenido->titulo      = $request->titulo;
        $contenido->informacion = $request->informacion;

        // Si sube imagen, la guardamos en base64
        if ($request->hasFile('img')) {
            $image       = $request->file('img');
            $extension   = $image->getClientOriginalExtension();
            $imagen      = file_get_contents($image);
            $base64Image = 'data:image/' . $extension . ';base64,' . base64_encode($imagen);

            $contenido->img = $base64Image;
        }

        $contenido->save();

        // Siempre regresamos al listado del admin
        return redirect()
            ->route('admin.contenido.index')
            ->with('success', 'Contenido creado con éxito');
    }

    /**
     * ACTUALIZAR CONTENIDO DESDE EL ADMIN
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'titulo'      => 'required|max:255',
            'informacion' => 'required',
            'img'         => 'nullable|image|mimes:jpg,png,jpeg,gif',
        ]);

        $contenido = Contenido::findOrFail($id);
        $contenido->titulo      = $request->titulo;
        $contenido->informacion = $request->informacion;

        // Si sube una nueva imagen, reemplazamos la anterior
        if ($request->hasFile('img')) {
            $image       = $request->file('img');
            $extension   = $image->getClientOriginalExtension();
            $imagen      = file_get_contents($image);
            $base64Image = 'data:image/' . $extension . ';base64,' . base64_encode($imagen);

            $contenido->img = $base64Image;
        }

        $contenido->save();

        return redirect()
            ->route('admin.contenido.index')
            ->with('success', 'Contenido actualizado con éxito');
    }

    /**
     * ELIMINAR CONTENIDO DESDE EL ADMIN
     */
    public function destroy($id)
    {
        $contenido = Contenido::findOrFail($id);
        $contenido->delete();

        return redirect()
            ->route('admin.contenido.index')
            ->with('success', 'Contenido eliminado con éxito');
    }

    /**
     * ✅ NUEVO:
     * LISTAR CONTENIDO PARA EL USUARIO (PÁGINA PÚBLICA)
     * Ruta: /contenido-educativo  ->  nombre: contenidoEducativo
     */
    public function publicIndex()
    {
        // El usuario solo ve lo que ya capturó el admin
        $contenidos = Contenido::orderBy('created_at', 'desc')->get();

        // Vista pública: resources/views/contenidoEducativo.blade.php
        return view('contenidoEducativo', compact('contenidos'));
    }
}
