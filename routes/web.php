<?php

use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

Route::get("/", [MainController::class, "createProduct"])->name("create_product");
Route::get("/update", [MainController::class, "updateProduct"])->name("update_product");
rOUTE::GET("/delete", [MainController::class, "deleteProduct"])->name("delete_product");
