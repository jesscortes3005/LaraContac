<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ContactController;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;
use Stancl\Tenancy\Middleware\InitializeTenancyByRequestData;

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
| Aquí usamos InitializeTenancyByRequestData. Este middleware leerá los datos
| de la petición (Headers, Query Params o Body) para identificar al inquilino
| y cargar automáticamente su base de datos/esquema correspondiente.
*/

Route::middleware([
    'api',
    // SE CAMBIÓ: Ahora usa el middleware correcto del paquete stancl/tenancy
    \Stancl\Tenancy\Middleware\InitializeTenancyByRequestData::class, 
])->prefix('api')->group(function () {
    
    // Ruta solicitada: api/users usando los métodos index y store
    Route::apiResource('users', ContactController::class)->only(['index', 'store','show','destroy']);
});