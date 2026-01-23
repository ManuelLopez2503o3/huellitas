<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\AdopcionController;
use App\Http\Controllers\MascotaController;
use App\Http\Controllers\PerrosController;
use App\Http\Controllers\Admin\MascotaAdminController;
use App\Http\Controllers\Admin\ContenidoAdminController;
use App\Http\Controllers\Admin\EntidadAdminController;
use App\Http\Controllers\ContenidoController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\Admin\UsuarioAdminController;
use App\Models\Entidad;
  use App\Http\Controllers\DashboardController;
  
 /*
|--------------------------------------------------------------------------
| RUTAS PÚBLICAS
|--------------------------------------------------------------------------
*/

// Página principal
Route::get('/', function () {
    return view('index');
})->name('home');

// Sobre nosotros
Route::get('/sobre-nosotros', function () {
    return view('sobreNosotros');
})->name('sobreNosotros');

// Login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// Registro
Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.submit');

// Chatbot principal
Route::get('/chatbot', [ChatbotController::class, 'index'])->name('chatbot');
Route::post('/chatbot/send', [ChatbotController::class, 'sendMessage'])->name('chat.send');

// Mostrar mascotas para adoptar (página pública)
Route::get('/adoptar', [MascotaController::class, 'index'])->name('adoptar');

// Contenido educativo (público)
Route::get('/contenido-educativo', [ContenidoController::class, 'index'])
    ->name('contenidoEducativo');

/*
|--------------------------------------------------------------------------
| RUTAS PROTEGIDAS (solo usuarios autenticados)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:usuario'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

    // Perfil del usuario
    Route::get('/perfil', [PerrosController::class, 'index'])->name('perfil');

    // CRUD Perros (mascotas del usuario)
    Route::post('/perros', [PerrosController::class, 'store'])->name('perros.store');
    Route::put('/perros/{id}', [PerrosController::class, 'update'])->name('perros.update');
    Route::delete('/perros/{id}', [PerrosController::class, 'destroy'])->name('perros.destroy');
    Route::put('/perros/{id}/estatus', [PerrosController::class, 'cambiarEstatus'])->name('perros.estatus');

    // CRUD Mascotas (no admin)
    Route::get('/mascotas', [MascotaController::class, 'index'])->name('mascotas.index');
    Route::get('/mascotas/create', [MascotaController::class, 'create'])->name('mascotas.create');
    Route::post('/mascotas', [MascotaController::class, 'store'])->name('mascotas.store');

    // Formulario de adopción
    Route::get('/formadoptar', [AdopcionController::class, 'formAdoptar'])->name('formadoptar');
    Route::post('/formadoptar', [AdopcionController::class, 'store'])->name('formadoptar.submit');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| OTRAS RUTAS PÚBLICAS
|--------------------------------------------------------------------------
*/

// Perfil público de usuario
Route::get('/usuario/{usuarioId}/perfil', [UsuarioController::class, 'verPerfil'])->name('usuario.perfil');

// Actualizar usuario (por si lo usas desde algún formulario público)
Route::put('/usuario/{id}', [RegisterController::class, 'update'])->name('usuario.update');

// Chat independiente (si lo usas en otra vista)
Route::post('/send-message', [ChatbotController::class, 'sendMessage'])->name('chat.simple.send');
Route::get('/chat', function () {
    return view('chat');
});

/*
|--------------------------------------------------------------------------
| RUTAS DEL PANEL ADMINISTRATIVO
|--------------------------------------------------------------------------
*/
        // Rutas de CRUD de mascotas
 
     // ===== Rutas de Mascotas (Admin) =====
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/mascotas', [MascotaAdminController::class, 'index'])->name('mascotas');
    Route::get('/mascotas/create', [MascotaAdminController::class, 'create'])->name('mascotas.create');
    Route::post('/mascotas', [MascotaAdminController::class, 'store'])->name('mascotas.store');
    Route::get('/mascotas/{id}/edit', [MascotaAdminController::class, 'edit'])->name('mascotas.edit');
    Route::put('/mascotas/{id}', [MascotaAdminController::class, 'update'])->name('mascotas.update');
    Route::delete('/mascotas/{id}', [MascotaAdminController::class, 'destroy'])->name('mascotas.destroy');
 

    // ===== CONTENIDO EDUCATIVO (ADMIN) =====
    Route::get('contenido', [ContenidoAdminController::class, 'index'])->name('contenido.index');
    Route::post('contenido', [ContenidoAdminController::class, 'store'])->name('contenido.store');
    Route::put('contenido/{id}', [ContenidoAdminController::class, 'update'])->name('contenido.update');
    Route::delete('contenido/{id}', [ContenidoAdminController::class, 'destroy'])->name('contenido.destroy');

    // ===== ENTIDADES COLABORADORAS (ADMIN) =====
      
    Route::get('/entidades', [EntidadAdminController::class, 'index'])->name('entidades.index');
    Route::post('/entidades', [EntidadAdminController::class, 'store'])->name('entidades.store');
    Route::put('/entidades/{id}', [EntidadAdminController::class, 'update'])->name('entidades.update');
    Route::delete('/entidades/{id}', [EntidadAdminController::class, 'destroy'])->name('entidades.destroy');
    // ===== USUARIOS REGISTRADOS (ADMIN) =====
    Route::get('/usuarios', [UsuarioAdminController::class, 'index'])->name('usuarios');
    Route::get('/usuarios/{id}/edit', [UsuarioAdminController::class, 'edit'])->name('usuarios.edit');
    Route::put('/usuarios/{id}', [UsuarioAdminController::class, 'update'])->name('usuarios.update');
    Route::delete('/usuarios/{id}', [UsuarioAdminController::class, 'destroy'])->name('usuarios.destroy');

    // **Ruta para almacenar un nuevo usuario (POST)**
    Route::post('/usuarios', [UsuarioAdminController::class, 'store'])->name('usuarios.store');  // Esta ruta faltaba
Route::resource('mascotas', MascotaAdminController::class);

// Ruta para el dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
 

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

});

     Route::get('/mapa', [PerrosController::class, 'mapa'])->name('mapa');