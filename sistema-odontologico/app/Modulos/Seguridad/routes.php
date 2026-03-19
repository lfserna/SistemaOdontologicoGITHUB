<?php

use App\Modulos\Seguridad\Controllers\AuthController;
use App\Modulos\Seguridad\Controllers\SetupInicialController;
use App\Modulos\Seguridad\Controllers\TenantAdminController;
use App\Modulos\Seguridad\Controllers\PermisosController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
	Route::get('/login', [AuthController::class, 'showLogin'])->name('seguridad.login.form');
	Route::post('/login', [AuthController::class, 'login'])->name('seguridad.login.submit');

	Route::get('/setup-inicial', [SetupInicialController::class, 'show'])->name('seguridad.setup.form');
	Route::post('/setup-inicial', [SetupInicialController::class, 'store'])->name('seguridad.setup.store');
});

Route::middleware(['auth', 'tenant'])->group(function (): void {
	Route::post('/logout', [AuthController::class, 'logout'])->name('seguridad.logout');

	Route::get('/seguridad/gestion', [TenantAdminController::class, 'index'])
		->middleware('permission:seguridad.administrar,seguridad.clientes.ver,seguridad.clientes.crear,seguridad.clientes.editar,seguridad.clientes.eliminar,seguridad.sucursales.ver,seguridad.sucursales.crear,seguridad.sucursales.editar,seguridad.sucursales.eliminar,seguridad.usuarios.ver,seguridad.usuarios.crear,seguridad.usuarios.editar,seguridad.usuarios.eliminar,seguridad.usuarios.asignar_cliente')
		->name('seguridad.gestion.index');

	Route::post('/seguridad/clientes', [TenantAdminController::class, 'storeCliente'])
		->middleware('permission:seguridad.administrar,seguridad.clientes.crear')
		->name('seguridad.clientes.store');

	Route::put('/seguridad/clientes/{cliente}', [TenantAdminController::class, 'updateCliente'])
		->middleware('permission:seguridad.administrar,seguridad.clientes.editar')
		->name('seguridad.clientes.update');

	Route::patch('/seguridad/clientes/{cliente}/estado', [TenantAdminController::class, 'toggleClienteEstado'])
		->middleware('permission:seguridad.administrar,seguridad.clientes.eliminar')
		->name('seguridad.clientes.toggle_estado');

	Route::post('/seguridad/sucursales', [TenantAdminController::class, 'storeSucursal'])
		->middleware('permission:seguridad.administrar,seguridad.sucursales.crear')
		->name('seguridad.sucursales.store');

	Route::put('/seguridad/sucursales/{sucursal}', [TenantAdminController::class, 'updateSucursal'])
		->middleware('permission:seguridad.administrar,seguridad.sucursales.editar')
		->name('seguridad.sucursales.update');

	Route::patch('/seguridad/sucursales/{sucursal}/estado', [TenantAdminController::class, 'toggleSucursalEstado'])
		->middleware('permission:seguridad.administrar,seguridad.sucursales.eliminar')
		->name('seguridad.sucursales.toggle_estado');

	Route::post('/seguridad/usuarios', [TenantAdminController::class, 'storeUsuario'])
		->middleware('permission:seguridad.administrar,seguridad.usuarios.crear')
		->name('seguridad.usuarios.store');

	Route::put('/seguridad/usuarios/{usuario}', [TenantAdminController::class, 'updateUsuario'])
		->middleware('permission:seguridad.administrar,seguridad.usuarios.editar')
		->name('seguridad.usuarios.update');

	Route::patch('/seguridad/usuarios/{usuario}/estado', [TenantAdminController::class, 'toggleUsuarioActivo'])
		->middleware('permission:seguridad.administrar,seguridad.usuarios.eliminar')
		->name('seguridad.usuarios.toggle_estado');

	Route::post('/seguridad/usuarios/asignar-cliente', [TenantAdminController::class, 'assignUsuarioCliente'])
		->middleware('permission:seguridad.administrar,seguridad.usuarios.asignar_cliente')
		->name('seguridad.usuarios.asignar_cliente');

	Route::post('/seguridad/configuracion', [TenantAdminController::class, 'storeConfiguracion'])
		->middleware('permission:seguridad.administrar,seguridad.configuracion.timezone,configuracion.sistema.editar')
		->name('seguridad.configuracion.store');

	Route::get('/seguridad/permisos', [PermisosController::class, 'index'])
		->middleware('permission:seguridad.administrar,seguridad.roles.ver,roles.ver,roles.crear,roles.asignar_permisos,usuarios.asignar_roles')
		->name('seguridad.permisos.index');

	Route::post('/seguridad/roles', [PermisosController::class, 'storeRol'])
		->middleware('permission:seguridad.administrar,roles.crear')
		->name('seguridad.roles.store');

	Route::post('/seguridad/roles/transferir', [PermisosController::class, 'transferRol'])
		->middleware('permission:super.admin')
		->name('seguridad.roles.transferir');

	Route::post('/seguridad/roles/{rol}/permisos', [PermisosController::class, 'syncRolePermisos'])
		->middleware('permission:seguridad.administrar,roles.asignar_permisos')
		->name('seguridad.roles.permisos.sync');

	Route::post('/seguridad/roles/eliminar', [PermisosController::class, 'destroyRol'])
		->middleware('permission:seguridad.administrar,roles.eliminar')
		->name('seguridad.roles.destroy');

	Route::post('/seguridad/usuarios/{usuario}/roles', [PermisosController::class, 'syncUsuarioRoles'])
		->middleware('permission:seguridad.administrar,usuarios.asignar_roles')
		->name('seguridad.usuarios.roles.sync');
});
