<?php

use App\Modulos\Odontograma\Controllers\OdontogramaController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'tenant'])->group(function (): void {
	Route::get('/consultas/{consultaId}/odontograma', [OdontogramaController::class, 'showConsulta'])
		->middleware(['permission:consultas.ver', 'permission:odontograma.ver'])
		->name('odontograma.consultas.show');

	Route::post('/consultas/{consultaId}/odontograma/registros', [OdontogramaController::class, 'store'])
		->middleware(['permission:consultas.ver', 'permission:odontograma.editar'])
		->name('odontograma.registros.store');

	Route::get('/historias-clinicas/{pacienteId}/odontograma', [OdontogramaController::class, 'showHistoria'])
		->middleware(['permission:historias.ver', 'permission:odontograma.ver'])
		->name('odontograma.historias.show');
});
