<?php

 namespace App\Http\Controllers;

use App\Models\Contenido;
use Illuminate\Http\Request;

class ContenidoController extends Controller
{
    // Mostrar todos los contenidos
    public function index()
    {
        $contenidos = Contenido::all(); // Obtener todos los contenidos de la base de datos
          return view('contenidoEducativo', compact('contenidos'));
    }

    // Mostrar el formulario para crear un nuevo contenido
    public function create()
    {
        return view('admin.contenido.create'); // Vista para crear contenido
    }

    // Almacenar el contenido en la base de datos
    public function store(Request $request)
    {
        // Validación de los datos
        $request->validate([
            'titulo' => 'required|string|max:255',
            'informacion' => 'required|string',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $contenido = new Contenido();
        $contenido->titulo = $request->titulo;
        $contenido->informacion = $request->informacion;

        // Guardar la imagen si se sube
        if ($request->hasFile('img')) {
            $imgPath = $request->file('img')->store('public/imagenes');
            $contenido->img = \Storage::url($imgPath); // Guardar la URL de la imagen
        }

        $contenido->save(); // Guardar el contenido en la base de datos

        return redirect()->route('contenido.index')->with('success', 'Contenido creado con éxito');
    }

    // Mostrar el formulario para editar el contenido
    public function edit($id)
    {
        $contenido = Contenido::find($id); // Buscar el contenido por ID
        return view('admin.contenido.edit', compact('contenido')); // Pasar el contenido a la vista
    }

    // Actualizar un contenido existente
    public function update(Request $request, $id)
    {
        // Validación de los datos
        $request->validate([
            'titulo' => 'required|string|max:255',
            'informacion' => 'required|string',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $contenido = Contenido::find($id);
        $contenido->titulo = $request->titulo;
        $contenido->informacion = $request->informacion;

        // Subir nueva imagen si se proporciona
        if ($request->hasFile('img')) {
            $imgPath = $request->file('img')->store('public/imagenes');
            $contenido->img = \Storage::url($imgPath);
        }

        $contenido->save(); // Guardar los cambios

        return redirect()->route('contenido.index')->with('success', 'Contenido actualizado con éxito');
    }

    // Eliminar el contenido
    public function destroy($id)
    {
        $contenido = Contenido::find($id);
        $contenido->delete(); // Eliminar el contenido de la base de datos

        return redirect()->route('contenido.index')->with('success', 'Contenido eliminado con éxito');
    }
}
