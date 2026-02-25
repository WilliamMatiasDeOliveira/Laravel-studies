<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SingleActionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UsoAbstractController;
use Illuminate\Support\Facades\Route;

// rota default quando não for encontrada a rota desejada
Route::fallback(function(){
    return "PAGINA NÃO ENCONTRADA !";
});

Route::get("/init", [MainController::class, "initMethod"])->name("init");
Route::get("/view", [MainController::class, "viewPage"])->name("view");

// rota para controller Single Action (controlador com apenas um metodo publico)
Route::get("/single", SingleActionController::class)->name("single");

// rotas para controller do tipo resource
// ver a referencia em php artisan route:list
Route::resource("user", UserController::class);

// rotas para agrupar controllers do tipo resource
Route::resources([
    "/clients" => ClientController::class,
    "/products" => ProductController::class
]);

// rota para demontração de uso do abstract controller
Route::get("/abstract-controller/{valor}", [UsoAbstractController::class, "transformToLower"]);
