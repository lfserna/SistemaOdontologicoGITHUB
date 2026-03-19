<?php

use App\Modulos\Pacientes\Controllers\PacienteController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'tenant'])->group(function (): void {
	Route::get('/pacientes', [PacienteController::class, 'index'])
		->middleware('permission:pacientes.ver')
		->name('pacientes.index');

	Route::get('/pacientes/crear', [PacienteController::class, 'create'])
		->middleware('permission:pacientes.crear')
		->name('pacientes.create');

	Route::post('/pacientes', [PacienteController::class, 'store'])
		->middleware('permission:pacientes.crear')
		->name('pacientes.store');

	Route::get('/pacientes/{id}', [PacienteController::class, 'show'])
		->middleware('permission:pacientes.ver')
		->name('pacientes.show');

	Route::get('/pacientes/{id}/editar', [PacienteController::class, 'edit'])
		->middleware('permission:pacientes.editar')
		->name('pacientes.edit');

	Route::put('/pacientes/{id}', [PacienteController::class, 'update'])
		->middleware('permission:pacientes.editar')
		->name('pacientes.update');

	Route::patch('/pacientes/{id}/estado', [PacienteController::class, 'changeState'])
		->middleware('permission:pacientes.eliminar')
		->name('pacientes.change_state');
});

