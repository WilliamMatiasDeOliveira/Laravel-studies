<?php

use App\Http\Controllers\MainController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

// rota para listar os produtos com o model Product
Route::get('/', [MainController::class, 'index']);

// teste para listar os produtos mais com um model com outro nome usando o protected $table para definir o nome da tabela
Route::get('/teste-model-com-nome-diferente-da-tabela', [MainController::class, 'testeModelComNomeDiferenteDaTabela']);
