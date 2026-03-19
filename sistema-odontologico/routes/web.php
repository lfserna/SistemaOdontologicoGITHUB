<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard.index')
        : redirect()->route('seguridad.login.form');
});

foreach (glob(app_path('Modulos/*/routes.php')) as $moduleRoutesFile) {
    require $moduleRoutesFile;
}
