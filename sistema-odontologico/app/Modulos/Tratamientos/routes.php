<?php

use App\Modulos\Tratamientos\Controllers\PlanTratamientoController;
use App\Modulos\Tratamientos\Controllers\PlanTratamientoDetalleController;
use App\Modulos\Tratamientos\Controllers\ProcedimientoRealizadoController;
use App\Modulos\Tratamientos\Controllers\TratamientoCatalogoController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'tenant'])->group(function (): void {
	Route::get('/tratamientos/catalogo', [TratamientoCatalogoController::class, 'index'])
		->middleware('permission:seguridad.administrar,tratamientos.ver')
		->name('tratamientos.catalogo.index');

	Route::post('/tratamientos/catalogo', [TratamientoCatalogoController::class, 'store'])
		->middleware('permission:seguridad.administrar,tratamientos.crear')
		->name('tratamientos.catalogo.store');

	Route::put('/tratamientos/catalogo/{tratamiento}', [TratamientoCatalogoController::class, 'update'])
		->middleware('permission:seguridad.administrar,tratamientos.editar')
		->name('tratamientos.catalogo.update');

	Route::patch('/tratamientos/catalogo/{tratamiento}/activo', [TratamientoCatalogoController::class, 'toggleActivo'])
		->middleware('permission:seguridad.administrar,tratamientos.eliminar')
		->name('tratamientos.catalogo.toggle_activo');

	Route::get('/tratamientos/planes', [PlanTratamientoController::class, 'index'])
		->middleware('permission:seguridad.administrar,planes_tratamiento.ver')
		->name('tratamientos.planes.index');

	Route::post('/tratamientos/planes', [PlanTratamientoController::class, 'store'])
		->middleware('permission:seguridad.administrar,planes_tratamiento.crear')
		->name('tratamientos.planes.store');

	Route::get('/tratamientos/planes/{plan}', [PlanTratamientoController::class, 'show'])
		->middleware('permission:seguridad.administrar,planes_tratamiento.ver')
		->name('tratamientos.planes.show');

	Route::patch('/tratamientos/planes/{plan}/estado', [PlanTratamientoController::class, 'updateEstado'])
		->middleware('permission:seguridad.administrar,planes_tratamiento.editar,planes_tratamiento.aprobar,planes_tratamiento.cancelar')
		->name('tratamientos.planes.estado.update');

	Route::post('/tratamientos/planes/{plan}/detalles', [PlanTratamientoDetalleController::class, 'store'])
		->middleware('permission:seguridad.administrar,planes_tratamiento.detalle.agregar')
		->name('tratamientos.planes.detalles.store');

	Route::put('/tratamientos/planes/{plan}/detalles/{detalle}', [PlanTratamientoDetalleController::class, 'update'])
		->middleware('permission:seguridad.administrar,planes_tratamiento.detalle.editar')
		->name('tratamientos.planes.detalles.update');

	Route::patch('/tratamientos/planes/{plan}/detalles/{detalle}/estado', [PlanTratamientoDetalleController::class, 'updateEstado'])
		->middleware('permission:seguridad.administrar,planes_tratamiento.detalle.editar')
		->name('tratamientos.planes.detalles.estado.update');

	Route::delete('/tratamientos/planes/{plan}/detalles/{detalle}', [PlanTratamientoDetalleController::class, 'destroy'])
		->middleware('permission:seguridad.administrar,planes_tratamiento.detalle.eliminar')
		->name('tratamientos.planes.detalles.destroy');

	Route::get('/tratamientos/procedimientos-realizados', [ProcedimientoRealizadoController::class, 'index'])
		->middleware('permission:seguridad.administrar,procedimientos_realizados.ver')
		->name('tratamientos.procedimientos.index');

	Route::post('/tratamientos/procedimientos-realizados', [ProcedimientoRealizadoController::class, 'store'])
		->middleware('permission:seguridad.administrar,procedimientos_realizados.crear')
		->name('tratamientos.procedimientos.store');

	Route::put('/tratamientos/procedimientos-realizados/{procedimiento}', [ProcedimientoRealizadoController::class, 'update'])
		->middleware('permission:seguridad.administrar,procedimientos_realizados.editar')
		->name('tratamientos.procedimientos.update');

	Route::delete('/tratamientos/procedimientos-realizados/{procedimiento}', [ProcedimientoRealizadoController::class, 'destroy'])
		->middleware('permission:seguridad.administrar,procedimientos_realizados.eliminar')
		->name('tratamientos.procedimientos.destroy');
});
