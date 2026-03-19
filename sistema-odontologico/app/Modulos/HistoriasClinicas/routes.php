<?php

use App\Modulos\HistoriasClinicas\Controllers\HistoriaClinicaController;
use App\Modulos\HistoriasClinicas\Controllers\HistoriaAlergiaController;
use App\Modulos\HistoriasClinicas\Controllers\HistoriaAlertaController;
use App\Modulos\HistoriasClinicas\Controllers\HistoriaAntecedenteController;
use App\Modulos\HistoriasClinicas\Controllers\HistoriaHabitoOralController;
use App\Modulos\HistoriasClinicas\Controllers\HistoriaHigieneOralController;
use App\Modulos\HistoriasClinicas\Controllers\HistoriaMedicamentoController;
use App\Modulos\HistoriasClinicas\Controllers\HistoriaNotaController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'tenant'])->group(function (): void {
	Route::get('/historias-clinicas/{pacienteId}', [HistoriaClinicaController::class, 'show'])
		->middleware('permission:historias.ver')
		->name('historias_clinicas.show');

	Route::get('/historias-clinicas/{pacienteId}/editar', [HistoriaClinicaController::class, 'edit'])
		->middleware('permission:historias.editar')
		->name('historias_clinicas.edit');

	Route::put('/historias-clinicas/{pacienteId}', [HistoriaClinicaController::class, 'update'])
		->middleware('permission:historias.editar')
		->name('historias_clinicas.update');

	Route::get('/historias-clinicas/{pacienteId}/antecedentes', [HistoriaClinicaController::class, 'show'])
		->middleware('permission:historias.ver')
		->name('historias_clinicas.antecedentes.index');

	Route::post('/historias-clinicas/{pacienteId}/antecedentes', [HistoriaAntecedenteController::class, 'store'])
		->middleware('permission:historias.editar')
		->name('historias_clinicas.antecedentes.store');

	Route::get('/historias-clinicas/{pacienteId}/medicamentos', [HistoriaClinicaController::class, 'show'])
		->middleware('permission:historias.ver')
		->name('historias_clinicas.medicamentos.index');

	Route::post('/historias-clinicas/{pacienteId}/medicamentos', [HistoriaMedicamentoController::class, 'store'])
		->middleware('permission:historias.editar')
		->name('historias_clinicas.medicamentos.store');

	Route::put('/historias-clinicas/{pacienteId}/medicamentos/{id}', [HistoriaMedicamentoController::class, 'update'])
		->middleware('permission:historias.editar')
		->name('historias_clinicas.medicamentos.update');

	Route::patch('/historias-clinicas/{pacienteId}/medicamentos/{id}/estado', [HistoriaMedicamentoController::class, 'cambiarEstado'])
		->middleware('permission:historias.editar')
		->name('historias_clinicas.medicamentos.estado');

	Route::get('/historias-clinicas/{pacienteId}/alergias', [HistoriaClinicaController::class, 'show'])
		->middleware('permission:historias.ver')
		->name('historias_clinicas.alergias.index');

	Route::post('/historias-clinicas/{pacienteId}/alergias', [HistoriaAlergiaController::class, 'store'])
		->middleware('permission:historias.editar')
		->name('historias_clinicas.alergias.store');

	Route::put('/historias-clinicas/{pacienteId}/alergias/{id}', [HistoriaAlergiaController::class, 'update'])
		->middleware('permission:historias.editar')
		->name('historias_clinicas.alergias.update');

	Route::patch('/historias-clinicas/{pacienteId}/alergias/{id}/estado', [HistoriaAlergiaController::class, 'cambiarEstado'])
		->middleware('permission:historias.editar')
		->name('historias_clinicas.alergias.estado');

	Route::get('/historias-clinicas/{pacienteId}/habitos-orales', [HistoriaClinicaController::class, 'show'])
		->middleware('permission:historias.ver')
		->name('historias_clinicas.habitos.index');

	Route::post('/historias-clinicas/{pacienteId}/habitos-orales', [HistoriaHabitoOralController::class, 'store'])
		->middleware('permission:historias.editar')
		->name('historias_clinicas.habitos.store');

	Route::get('/historias-clinicas/{pacienteId}/higiene-oral', [HistoriaClinicaController::class, 'show'])
		->middleware('permission:historias.ver')
		->name('historias_clinicas.higiene.index');

	Route::post('/historias-clinicas/{pacienteId}/higiene-oral', [HistoriaHigieneOralController::class, 'store'])
		->middleware('permission:historias.editar')
		->name('historias_clinicas.higiene.store');

	Route::get('/historias-clinicas/{pacienteId}/alertas', [HistoriaClinicaController::class, 'show'])
		->middleware('permission:historias.ver')
		->name('historias_clinicas.alertas.index');

	Route::post('/historias-clinicas/{pacienteId}/alertas', [HistoriaAlertaController::class, 'store'])
		->middleware('permission:historias.editar')
		->name('historias_clinicas.alertas.store');

	Route::put('/historias-clinicas/{pacienteId}/alertas/{id}', [HistoriaAlertaController::class, 'update'])
		->middleware('permission:historias.editar')
		->name('historias_clinicas.alertas.update');

	Route::patch('/historias-clinicas/{pacienteId}/alertas/{id}/estado', [HistoriaAlertaController::class, 'cambiarEstado'])
		->middleware('permission:historias.editar')
		->name('historias_clinicas.alertas.estado');

	Route::get('/historias-clinicas/{pacienteId}/notas', [HistoriaClinicaController::class, 'show'])
		->middleware('permission:historias.ver')
		->name('historias_clinicas.notas.index');

	Route::post('/historias-clinicas/{pacienteId}/notas', [HistoriaNotaController::class, 'store'])
		->middleware('permission:historias.editar')
		->name('historias_clinicas.notas.store');
});

