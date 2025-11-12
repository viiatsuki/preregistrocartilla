<?php

use App\Http\Controllers\PreregistroController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Página de inicio - redirige según el rol del usuario
Route::get('/', function () {
    if (Auth::check()) {
        if (Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('cliente.dashboard');
    }
    return redirect()->route('login');
});

// Rutas de autenticación
Auth::routes();

// =====================================================
// RUTAS PARA CLIENTES (Usuarios normales)
// =====================================================
Route::middleware(['auth'])->group(function () {
    // Dashboard del cliente
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('cliente.dashboard');
    
    // Ruta de confirmación de preregistro (debe ir antes del resource)
    Route::get('preregistro/{preregistro}/confirmacion', [PreregistroController::class, 'confirmacion'])->name('preregistro.confirmacion');
    
    // Rutas de preregistro (solo para clientes)
    Route::resource('preregistro', PreregistroController::class);
    
    // Rutas de documentos
    Route::resource('documentos', DocumentoController::class);
    
    // Rutas de perfil
    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');
});

// =====================================================
// RUTAS PARA ADMINISTRADORES (Servidor)
// =====================================================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard administrativo
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    
    // Gestión de preregistros
    Route::get('/preregistros', [AdminController::class, 'preregistros'])->name('preregistros');
    Route::get('/preregistros/{preregistro}', [AdminController::class, 'show'])->name('preregistros.show');
    Route::patch('/preregistros/{preregistro}/aprobar', [AdminController::class, 'aprobar'])->name('preregistros.aprobar');
    Route::patch('/preregistros/{preregistro}/rechazar', [AdminController::class, 'rechazar'])->name('preregistros.rechazar');
});
