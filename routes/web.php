<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ==============================================================
// CRIAÇÃO DE SEEDER
// ==============================================================
// php artisan make:seeder UserTableSeeder

