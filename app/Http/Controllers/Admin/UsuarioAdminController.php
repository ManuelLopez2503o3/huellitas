<?php

 namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Http\Request;

class UsuarioAdminController extends Controller
{
    // Mostrar todos los usuarios
    public function index()
    {
        // Obtener todos los usuarios sin ningún filtro
        $usuarios = Usuario::all(); // Trae todos los usuarios sin ningún orden específico

        return view('dashboard.usuarios', compact('usuarios')); // Pasar los usuarios a la vista
    }

    // Agregar un nuevo usuario
    public function store(Request $request)
    {
        // Validación de datos
        $request->validate([
            'nombre'    => 'required|string|max:150',
            'apellidos' => 'required|string|max:150',
            'correo'    => 'required|email|max:150|unique:usuarios,correo',
            'numero_tel'=> 'nullable|string|max:30',
            'rol'       => 'required|string|in:usuario,admin',
            'imagen'    => 'nullable|image|mimes:jpg,jpeg,png,gif,webp',
        ]);

        // Crear nuevo usuario
        $usuario = new Usuario();
        $usuario->nombre    = $request->nombre;
        $usuario->apellidos = $request->apellidos;
        $usuario->correo    = $request->correo;
        $usuario->numero_tel= $request->numero_tel;
        $usuario->rol       = $request->rol;

        // Subir imagen si existe
        if ($request->hasFile('imagen')) {
            $image     = $request->file('imagen');
            $extension = $image->getClientOriginalExtension();
            $data      = file_get_contents($image->getRealPath());
            $base64    = 'data:image/' . $extension . ';base64,' . base64_encode($data);
            $usuario->imagen = $base64;
        }

        $usuario->save(); // Guardar en la base de datos

        return redirect()->route('admin.usuarios')->with('success', 'Usuario creado con éxito');
    }

    // Mostrar el formulario para editar un usuario
    public function edit($id)
    {
        // Obtener el usuario por su ID
        $usuario = Usuario::findOrFail($id);

        // Pasar el usuario a la vista de edición
        return view('dashboard.usuarios.edit', compact('usuario'));
    }

    // Actualizar un usuario
    public function update(Request $request, $id)
    {
        // Validación de datos
        $request->validate([
            'nombre'    => 'required|string|max:150',
            'apellidos' => 'required|string|max:150',
            'correo'    => 'required|email|max:150|unique:usuarios,correo,' . $id . ',id_usuario', // Usar 'id_usuario'
            'numero_tel'=> 'nullable|string|max:30',
            'rol'       => 'required|string|in:usuario,admin',
            'imagen'    => 'nullable|image|mimes:jpg,jpeg,png,gif,webp',
        ]);

        // Obtener el usuario por su ID
        $usuario = Usuario::findOrFail($id);
        $usuario->nombre    = $request->nombre;
        $usuario->apellidos = $request->apellidos;
        $usuario->correo    = $request->correo;
        $usuario->numero_tel= $request->numero_tel;
        $usuario->rol       = $request->rol;

        // Si sube una nueva imagen, reemplazamos la anterior
        if ($request->hasFile('imagen')) {
            $image     = $request->file('imagen');
            $extension = $image->getClientOriginalExtension();
            $data      = file_get_contents($image->getRealPath());
            $base64    = 'data:image/' . $extension . ';base64,' . base64_encode($data);
            $usuario->imagen = $base64;
        }

        $usuario->save(); // Guardamos los cambios

        return redirect()->route('admin.usuarios')->with('success', 'Usuario actualizado con éxito');
    }

    // Eliminar un usuario
    public function destroy($id)
    {
        // Obtener el usuario por su ID
        $usuario = Usuario::findOrFail($id);

        // Eliminar el usuario
        $usuario->delete();

        return redirect()->route('admin.usuarios')->with('success', 'Usuario eliminado con éxito');
    }
}
