<?php

use App\Modulos\Consultas\Controllers\ConsultaController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'tenant'])->group(function (): void {
	Route::get('/consultas', [ConsultaController::class, 'index'])
		->middleware('permission:consultas.ver')
		->name('consultas.index');

	Route::get('/consultas/crear', [ConsultaController::class, 'create'])
		->middleware('permission:consultas.crear')
		->name('consultas.create');

	Route::post('/consultas', [ConsultaController::class, 'store'])
		->middleware('permission:consultas.crear')
		->name('consultas.store');

	Route::get('/consultas/{id}', [ConsultaController::class, 'show'])
		->middleware('permission:consultas.ver')
		->name('consultas.show');

	Route::get('/consultas/{id}/editar', [ConsultaController::class, 'edit'])
		->middleware('permission:consultas.editar')
		->name('consultas.edit');

	Route::put('/consultas/{id}', [ConsultaController::class, 'update'])
		->middleware('permission:consultas.editar')
		->name('consultas.update');

	Route::post('/consultas/{id}/evoluciones', [ConsultaController::class, 'storeEvolucion'])
		->middleware('permission:consultas.editar')
		->name('consultas.evoluciones.store');
});
