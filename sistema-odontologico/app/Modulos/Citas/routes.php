<?php

use App\Modulos\Citas\Controllers\CitaController;
use App\Modulos\Citas\Controllers\DoctorController;
use App\Modulos\Citas\Controllers\EspecialidadController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'tenant'])->group(function (): void {
	Route::get('/especialidades', [EspecialidadController::class, 'index'])
		->middleware('permission:especialidades.ver')
		->name('especialidades.index');

	Route::get('/especialidades/crear', [EspecialidadController::class, 'create'])
		->middleware('permission:especialidades.crear')
		->name('especialidades.create');

	Route::post('/especialidades', [EspecialidadController::class, 'store'])
		->middleware('permission:especialidades.crear')
		->name('especialidades.store');

	Route::get('/especialidades/{id}/editar', [EspecialidadController::class, 'edit'])
		->middleware('permission:especialidades.editar')
		->name('especialidades.edit');

	Route::put('/especialidades/{id}', [EspecialidadController::class, 'update'])
		->middleware('permission:especialidades.editar')
		->name('especialidades.update');

	Route::patch('/especialidades/{id}/estado', [EspecialidadController::class, 'changeState'])
		->middleware('permission:especialidades.eliminar')
		->name('especialidades.change_state');

	Route::get('/doctores', [DoctorController::class, 'index'])
		->middleware('permission:doctores.ver')
		->name('doctores.index');

	Route::get('/doctores/crear', [DoctorController::class, 'create'])
		->middleware('permission:doctores.crear')
		->name('doctores.create');

	Route::post('/doctores', [DoctorController::class, 'store'])
		->middleware('permission:doctores.crear')
		->name('doctores.store');

	Route::get('/doctores/{id}/editar', [DoctorController::class, 'edit'])
		->middleware('permission:doctores.editar')
		->name('doctores.edit');

	Route::put('/doctores/{id}', [DoctorController::class, 'update'])
		->middleware('permission:doctores.editar')
		->name('doctores.update');

	Route::patch('/doctores/{id}/estado', [DoctorController::class, 'changeState'])
		->middleware('permission:doctores.eliminar')
		->name('doctores.change_state');

	Route::get('/citas', [CitaController::class, 'index'])
		->middleware('permission:citas.ver')
		->name('citas.index');

	Route::get('/citas/agenda', [CitaController::class, 'agenda'])
		->middleware('permission:citas.ver')
		->name('citas.agenda');

	Route::get('/citas/listado', [CitaController::class, 'listado'])
		->middleware('permission:citas.ver')
		->name('citas.listado');

	Route::get('/citas/calendario', [CitaController::class, 'calendario'])
		->middleware('permission:citas.ver')
		->name('citas.calendario');

	Route::get('/citas/crear', [CitaController::class, 'create'])
		->middleware('permission:citas.crear')
		->name('citas.create');

	Route::post('/citas', [CitaController::class, 'store'])
		->middleware('permission:citas.crear')
		->name('citas.store');

	Route::get('/citas/disponibilidad', [CitaController::class, 'disponibilidad'])
		->middleware('permission:citas.ver')
		->name('citas.disponibilidad');

	Route::get('/citas/{id}', [CitaController::class, 'show'])
		->middleware('permission:citas.ver')
		->name('citas.show');

	Route::get('/citas/{id}/editar', [CitaController::class, 'edit'])
		->middleware('permission:citas.editar')
		->name('citas.edit');

	Route::put('/citas/{id}', [CitaController::class, 'update'])
		->middleware('permission:citas.editar')
		->name('citas.update');

	Route::patch('/citas/{id}/estado', [CitaController::class, 'cambiarEstado'])
		->middleware('permission:citas.editar')
		->name('citas.estado');

	Route::patch('/citas/{id}/cancelar', [CitaController::class, 'cancelar'])
		->middleware('permission:citas.cancelar')
		->name('citas.cancelar');

	Route::get('/citas/{id}/abrir-consulta', [CitaController::class, 'abrirConsulta'])
		->middleware('permission:consultas.crear')
		->name('citas.abrir_consulta');
});
