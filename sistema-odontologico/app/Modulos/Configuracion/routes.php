<?php

use App\Modulos\Configuracion\Controllers\ConfiguracionClinicaController;
use App\Modulos\Configuracion\Controllers\ConfiguracionSistemaController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'tenant'])->group(function (): void {
	Route::get('/configuracion/clinica', [ConfiguracionClinicaController::class, 'index'])
		->middleware('permission:configuracion.editar')
		->name('configuracion.index');

	Route::put('/configuracion/clinica/nomenclatura', [ConfiguracionClinicaController::class, 'updateNomenclatura'])
		->middleware('permission:configuracion.editar')
		->name('configuracion.clinica.nomenclatura.update');

	Route::put('/configuracion/clinica/estados-odontograma', [ConfiguracionClinicaController::class, 'updateEstados'])
		->middleware('permission:configuracion.editar')
		->name('configuracion.clinica.estados.update');

	Route::put('/configuracion/clinica/superficies-dentales', [ConfiguracionClinicaController::class, 'updateSuperficies'])
		->middleware('permission:configuracion.editar')
		->name('configuracion.clinica.superficies.update');

	Route::get('/configuracion/disponibilidad-citas', [ConfiguracionClinicaController::class, 'disponibilidadIndex'])
		->middleware('permission:configuracion.editar')
		->name('configuracion.disponibilidad.index');

	Route::put('/configuracion/disponibilidad-citas', [ConfiguracionClinicaController::class, 'updateDisponibilidadCitas'])
		->middleware('permission:configuracion.editar')
		->name('configuracion.disponibilidad.update');

	Route::get('/configuracion/sistema', [ConfiguracionSistemaController::class, 'index'])
		->middleware('permission:seguridad.administrar,configuracion.editar,configuracion.sistema.ver,configuracion.sistema.editar,configuracion.sistema.colores.editar,configuracion.sistema.zona_horaria.editar,seguridad.configuracion.timezone')
		->name('configuracion.sistema.index');

	Route::get('/configuracion/sistema/colores', [ConfiguracionSistemaController::class, 'colorsIndex'])
		->middleware('permission:seguridad.administrar,configuracion.editar,configuracion.sistema.ver,configuracion.sistema.editar,configuracion.sistema.colores.editar')
		->name('configuracion.sistema.colores.index');

	Route::put('/configuracion/sistema/colores', [ConfiguracionSistemaController::class, 'updateColors'])
		->middleware('permission:seguridad.administrar,configuracion.editar,configuracion.sistema.editar,configuracion.sistema.colores.editar')
		->name('configuracion.sistema.colores.update');

	Route::post('/configuracion/sistema/colores/estilos', [ConfiguracionSistemaController::class, 'storeStyle'])
		->middleware('permission:seguridad.administrar,configuracion.editar,configuracion.sistema.editar,configuracion.sistema.colores.editar')
		->name('configuracion.sistema.colores.styles.store');

	Route::post('/configuracion/sistema/colores/estilos/{style}/activar', [ConfiguracionSistemaController::class, 'activateStyle'])
		->middleware('permission:seguridad.administrar,configuracion.editar,configuracion.sistema.editar,configuracion.sistema.colores.editar')
		->name('configuracion.sistema.colores.styles.activate');

	Route::delete('/configuracion/sistema/colores/estilos/{style}', [ConfiguracionSistemaController::class, 'destroyStyle'])
		->middleware('permission:seguridad.administrar,configuracion.editar,configuracion.sistema.editar,configuracion.sistema.colores.editar')
		->name('configuracion.sistema.colores.styles.destroy');

	Route::post('/configuracion/sistema/colores/estilos/{style}/copiar', [ConfiguracionSistemaController::class, 'copyStyle'])
		->middleware('permission:super.admin')
		->name('configuracion.sistema.colores.styles.copy');

	Route::get('/configuracion/sistema/zona-horaria', [ConfiguracionSistemaController::class, 'timezoneIndex'])
		->middleware('permission:seguridad.administrar,configuracion.editar,configuracion.sistema.ver,configuracion.sistema.editar,configuracion.sistema.zona_horaria.editar,seguridad.configuracion.timezone')
		->name('configuracion.sistema.zona-horaria.index');

	Route::put('/configuracion/sistema/zona-horaria', [ConfiguracionSistemaController::class, 'updateTimezone'])
		->middleware('permission:seguridad.administrar,configuracion.editar,configuracion.sistema.editar,configuracion.sistema.zona_horaria.editar,seguridad.configuracion.timezone')
		->name('configuracion.sistema.zona-horaria.update');

	Route::post('/configuracion/sistema/restablecer-colores', [ConfiguracionSistemaController::class, 'resetTheme'])
		->middleware('permission:seguridad.administrar,configuracion.editar,configuracion.sistema.editar,configuracion.sistema.colores.editar')
		->name('configuracion.sistema.reset_colors');
});
