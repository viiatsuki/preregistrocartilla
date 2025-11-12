<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Preregistro;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // Si es administrador, redirigir al dashboard administrativo
        if (Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }
        
        // Verificar si el usuario ya tiene un pre-registro
        $preregistro = Preregistro::where('user_id', Auth::id())
            ->with(['documentos', 'citaActiva'])
            ->first();
        
        // Si no tiene pre-registro, redirigir al formulario
        if (!$preregistro) {
            return redirect()->route('preregistro.create');
        }
        
        // Obtener la cita activa
        $cita = $preregistro->citaActiva;
        
        // Si ya tiene pre-registro, mostrar el dashboard del cliente
        return view('cliente.dashboard', compact('preregistro', 'cita'));
    }
}
