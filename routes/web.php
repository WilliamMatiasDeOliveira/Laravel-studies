<?php

use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

// rota para mostrar o blade @extends
// e tambem ver envio de dados atraves da view
Route::get("/", [MainController::class, "showView"]);

// rota dedicada introdução ao blade
Route::get("/blade-introduction", [MainController::class, "showViewBlade"]);
