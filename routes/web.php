<?php

use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

Route::get("/", [MainController::class, "index"]);

// RELAÇÃO 1 : 1
Route::get("/one-to-one", [MainController::class, "oneToOne"]);
// RELAÇÃO 1 : N
Route::get("/one-to-many", [MainController::class, "oneToMany"]);
// pertence ha
Route::get("/belongs-to", [MainController::class, "belongsTo"]);
// RELAÇÃO N : N
Route::get("/many-to-many", [MainController::class, "manyToMany"]);
// METODO COM QUERIES IMPLEMENTANDO FILTROS NAS PESQUISAS
Route::get("/queries", [MainController::class, "queries"]);
// OBTENDO OS MESMOS RESULTADOS SEM RELAÇÕES
Route::get("/no-relation", [MainController::class, "noRelation"]);
// TRABALHANDO COM ELOQUENT COLLECTIONS
Route::get("/collections", [MainController::class, "collections"]);
// TRABALHANDO COM SERIALIZAÇÃO
Route::get("/serialization", [MainController::class, "serialization"]);
