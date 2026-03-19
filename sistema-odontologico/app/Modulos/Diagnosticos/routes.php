<?php

use App\Modulos\Diagnosticos\Controllers\DiagnosticoController;
use App\Modulos\Diagnosticos\Controllers\DiagnosticoCatalogoController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'tenant'])->group(function (): void {
	Route::get('/diagnosticos/catalogo', [DiagnosticoCatalogoController::class, 'index'])
		->middleware('permission:seguridad.administrar,diagnosticos.catalogo.ver')
		->name('diagnosticos.catalogo.index');

	Route::post('/diagnosticos/catalogo', [DiagnosticoCatalogoController::class, 'store'])
		->middleware('permission:seguridad.administrar,diagnosticos.catalogo.crear')
		->name('diagnosticos.catalogo.store');

	Route::put('/diagnosticos/catalogo/{catalogo}', [DiagnosticoCatalogoController::class, 'update'])
		->middleware('permission:seguridad.administrar,diagnosticos.catalogo.editar')
		->name('diagnosticos.catalogo.update');

	Route::patch('/diagnosticos/catalogo/{catalogo}/activo', [DiagnosticoCatalogoController::class, 'toggleActivo'])
		->middleware('permission:seguridad.administrar,diagnosticos.catalogo.eliminar')
		->name('diagnosticos.catalogo.toggle_activo');

	Route::get('/diagnosticos', [DiagnosticoController::class, 'index'])
		->middleware('permission:seguridad.administrar,diagnosticos.ver')
		->name('diagnosticos.index');

	Route::post('/diagnosticos', [DiagnosticoController::class, 'store'])
		->middleware('permission:seguridad.administrar,diagnosticos.crear')
		->name('diagnosticos.store');

	Route::put('/diagnosticos/{diagnostico}', [DiagnosticoController::class, 'update'])
		->middleware('permission:seguridad.administrar,diagnosticos.editar')
		->name('diagnosticos.update');

	Route::delete('/diagnosticos/{diagnostico}', [DiagnosticoController::class, 'destroy'])
		->middleware('permission:seguridad.administrar,diagnosticos.eliminar')
		->name('diagnosticos.destroy');
});
