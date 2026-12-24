<?php

use App\Http\Controllers\AlmacenController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ClienteproveedorController;
use App\Http\Controllers\NotaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SucursalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// AUTENTICACION (login, register, profile, logout)

Route::prefix('/v1/auth')->group(function(){

    Route::post("/login", [AuthController::class, "funLogin"]);
    Route::post("/register", [AuthController::class, "funRegistro"]);
    
    Route::middleware('auth:sanctum')->group(function(){
    
        Route::get("/profile", [AuthController::class, "funPerfil"]);
        Route::post("/logout", [AuthController::class, "funSalir"]);
    
    });
});

Route::get("nota/{id}/generar-pdf", [NotaController::class, "funGenerarReporteNotaPDF"]);
Route::get("producto/lista-reporte-pdf", [ProductoController::class, "funGenerarReporteListaPDF"]);

Route::middleware('auth:sanctum')->group(function(){

    // REPORTE PDF LISTA PRODUCTOS

    Route::post("producto/{id}/actualizar-imagen", [ProductoController::class, "funSubirImagen"]);

    // CRUD Usuario
    Route::get("/usuario", [UsuarioController::class, "funListar"]);
    Route::post("/usuario", [UsuarioController::class, "funGuardar"]);
    Route::get("/usuario/{id}", [UsuarioController::class, "funMostrar"]);
    Route::put("/usuario/{id}", [UsuarioController::class, "funModificar"]);
    Route::delete("/usuario/{id}", [UsuarioController::class, "funEliminar"]);


    Route::apiResource("/categoria", CategoriaController::class );

    Route::apiResource("/role", RoleController::class);
    Route::apiResource("/sucursal", SucursalController::class);
    Route::apiResource("/producto", ProductoController::class);
    Route::apiResource("/almacen", AlmacenController::class);

    Route::apiResource("/nota", NotaController::class);
    Route::apiResource("/clienteproveedor", ClienteproveedorController::class);

});



Route::get("/no-autorizado", function(){
    return response()->json(["mensaje" => "No estas autorizado a ver esta pagina"]);
})->name('login');
