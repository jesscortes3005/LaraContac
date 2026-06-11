<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ContactController;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
|
| Here you can register the tenant routes for your application.
| These routes are loaded by the TenantRouteServiceProvider.
|
| Feel free to customize them however you want. Good luck!
|
*/

Route::middleware([
    'web',
    \Stancl\Tenancy\Middleware\InitializeTenancyByDomain::class,
    \Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains::class,
])->group(function () {
    Route::get('/', function () {
        return 'Entorno web del inquilino.';
    });
});


/*
|--------------------------------------------------------------------------
| Rutas para la API Móvil (Android Studio)
|--------------------------------------------------------------------------
| Aquí usamos InitializeTenancyByHeader. Este middleware leerá la cabecera HTTP 
| 'X-Tenant' que mandará Android y cargará automáticamente la base de datos 
| del Tenant cuyo ID coincida con ese UUID o valor enviado.
*/

Route::middleware([
    'api',
    // Inicializa al inquilino usando un header personalizado de la app móvil (ej: X-Tenant)
    \Stancl\Tenancy\Middleware\InitializeTenancyByHeader::class, 
])->prefix('api')->group(function () {
    
    // Ruta solicitada: api/users usando los métodos index y store
    Route::apiResource('users', ContactController::class)->only(['index', 'store']);
});
