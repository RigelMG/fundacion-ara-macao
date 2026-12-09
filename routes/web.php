<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistroController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\CapacitacionController;
use App\Http\Controllers\VoluntarioController;
use App\Http\Controllers\PortalVoluntarioController;
use App\Http\Controllers\EmergenciaController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\CarnetController;
use App\Http\Controllers\DisponibilidadVoluntarioController;
use App\Http\Controllers\NotificacionController;

Route::get('/', function () {
    return view('welcome');
})->name('inicio.publico');

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/registro', function () {
    return view('registro');
})->name('registro');

Route::post('/registro', [RegistroController::class, 'store'])
    ->name('registro.store');

Route::post('/login', [LoginController::class, 'store'])
    ->name('login.store');

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')
    ->prefix('admin')
    ->group(function () {
        $verificarAdmin = function () {
            if (auth()->user()->rol !== 'admin') {
                abort(403, 'Acceso restringido a personal administrativo.');
            }
        };

        Route::get('/dashboard', function () use ($verificarAdmin) {$verificarAdmin();
            return view('admin.dashboard');
        })->name('admin.dashboard');

        Route::get('/inicio', function () use ($verificarAdmin) {$verificarAdmin();
            return redirect()->route('voluntarios.index');
        })->name('admin.inicio');

        Route::get('/personal', function () use ($verificarAdmin) {$verificarAdmin();
            return app(DisponibilidadVoluntarioController::class)->index();
        })->name('admin.personal');

        Route::get('/personal/{id}', function ($id) use ($verificarAdmin) {$verificarAdmin();
            return app(DisponibilidadVoluntarioController::class)->show($id);
        })->name('admin.personal.show');

        Route::post('/personas', [
            PersonaController::class,
            'store'
        ])->name('admin.personas.store');

        Route::get('/capacitaciones', function () use ($verificarAdmin) {$verificarAdmin();
            $personas = \App\Models\Persona::orderBy('nombre')->get();$voluntarios = \App\Models\Voluntario::with('user', 'persona')
                ->whereNotNull('user_id')
                ->whereNotNull('persona_id')
                ->whereHas('user', function ($query) {$query->where('rol', 'voluntario');
                })
                ->orderBy('nombre')
                ->get();
            $capacitaciones = \App\Models\Capacitacion::with('persona')
                ->orderByDesc('fecha')
                ->orderByDesc('id')
                ->get();

            return view('admin.capacitaciones', compact(
                'personas',
                'voluntarios',
                'capacitaciones'
            ));
        })->name('admin.capacitaciones');

        Route::post('/capacitaciones', [
            CapacitacionController::class,
            'store'
        ])->name('admin.capacitaciones.store');

        Route::get('/voluntarios/nuevo', [
            VoluntarioController::class,
            'create'
        ])->name('voluntarios.create');

        Route::post('/voluntarios', [
            VoluntarioController::class,
            'store'
        ])->name('voluntarios.store');

        Route::get('/voluntarios', [
            VoluntarioController::class,
            'index'
        ])->name('voluntarios.index');

        Route::get('/voluntarios/{id}/editar', [
            VoluntarioController::class,
            'edit'
        ])->name('voluntarios.edit');

        Route::put('/voluntarios/{id}', [
            VoluntarioController::class,
            'update'
        ])->name('voluntarios.update');

        Route::delete('/voluntarios/{id}', [
            VoluntarioController::class,
            'destroy'
        ])->name('voluntarios.destroy');

        Route::get('/emergencias/nuevo', [
            EmergenciaController::class,
            'create'
        ])->name('emergencias.create');

        Route::post('/emergencias', [
            EmergenciaController::class,
            'store'
        ])->name('emergencias.store');

        Route::get('/emergencias', [
            EmergenciaController::class,
            'index'
        ])->name('emergencias.index');

        Route::delete('/emergencias/{id}', [
            EmergenciaController::class,
            'destroy'
        ])->name('emergencias.destroy');

        Route::get('/inventario', [
            InventarioController::class,
            'index'
        ])->name('inventario.index');

        Route::post('/inventario', [
            InventarioController::class,
            'store'
        ])->name('inventario.store');

        Route::delete('/inventario/{id}', [
            InventarioController::class,
            'destroy'
        ])->name('inventario.destroy');

        Route::get('/carnet', [
            CarnetController::class,
            'index'
        ])->name('carnet.index');

        Route::post('/carnet/{id}/foto', [
            CarnetController::class,
            'subirFoto'
        ])->name('carnet.foto');

        Route::delete('/carnet/{id}/foto', [
            CarnetController::class,
            'quitarFoto'
        ])->name('carnet.quitar');
    });

Route::middleware('auth')
    ->prefix('voluntario')
    ->name('voluntario.')
    ->group(function () {
        Route::get('/', [
            PortalVoluntarioController::class,
            'index'
        ])->name('inicio');

        Route::get('/editar-perfil', [
            PortalVoluntarioController::class,
            'edit'
        ])->name('edit');

        Route::put('/perfil', [
            PortalVoluntarioController::class,
            'update'
        ])->name('update');

        Route::get('/datos-personales', [
            PortalVoluntarioController::class,
            'datosPersonales'
        ])->name('datos');

        Route::post('/datos-personales', [
            PortalVoluntarioController::class,
            'guardarDatosPersonales'
        ])->name('datos.store');

        Route::patch('/notificaciones/{notificacion}/estado', [
            NotificacionController::class,
            'actualizarEstado'
        ])->name('notificaciones.estado');

        Route::delete('/notificaciones/{notificacion}', [
            NotificacionController::class,
            'destroy'
        ])->name('notificaciones.destroy');
    });

Route::get('/personal', function () {
    return redirect()->route('login');
});