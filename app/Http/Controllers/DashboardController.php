<?php

namespace App\Http\Controllers;

use App\Models\Entidad;

class DashboardController extends Controller
{
    public function index()
    {
        // Contar las entidades activas e inactivas
        $activos = Entidad::where('estatus', true)->count();  // Número de entidades activas
        $inactivos = Entidad::where('estatus', false)->count();  // Número de entidades inactivas

        // Pasar los datos a la vista
        return view('dashboard.dashboard', compact('activos', 'inactivos'));
    }
}
