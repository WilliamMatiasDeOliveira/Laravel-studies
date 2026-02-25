<?php

use App\Http\Controllers\MainController;
use App\Http\Middleware\EndMiddleware;
use App\Http\Middleware\StartMiddleware;
use Illuminate\Support\Facades\Route;

// rotas para demonstrar o uso de middlewares
// Route::get("/", [MainController::class, "index"])->name("index")->middleware(StartMiddleware::class);

// Route::get("/about", [MainController::class, "about"])->name("about")->middleware(EndMiddleware::class);

// Route::middleware(StartMiddleware::class, EndMiddleware::class)->group(function(){
//     Route::get("/contact", [MainController::class, "contact"])->name("contact");
// });



// uso de middlewares globais
// na pasta bootstrap/app.php
// todas as rotas estão sendo afetadas pela chamada da middleware em bootstrap/app
// Route::get("/", [MainController::class, "index"])->name("index");
// Route::get("/about", [MainController::class, "about"])->name("about");
// Route::get("/contact", [MainController::class, "contact"])->name("contact");


// rotas afetadas por um grupo de middlewares criado em bootstrap/app
Route::middleware(["rodar_antes", "rodar_depois"])->group(function(){
    Route::get("/", [MainController::class, "index"])->name("index");
    Route::get("/about", [MainController::class, "about"])->name("about");
    Route::get("/contact", [MainController::class, "contact"])->name("contact");

});
