<?php

use App\Modulos\Dashboard\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'tenant'])->group(function (): void {
	Route::get('/dashboard', [DashboardController::class, 'index'])
		->middleware('permission:dashboard.ver,seguridad.administrar')
		->name('dashboard.index');
});
