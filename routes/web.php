<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get("/teste-connection", function () {
    DB::connection("mysql")->getPdo();
    echo "connectado com sucesso";
});

/**
     * Metodo que define a estrutura da tabela
     */
    //=========================================================
    // CRIAÇÃO DE MIGRATION
    //=========================================================
    // php artisan make:migration create_usuarios_table

    //=========================================================
    // RODAR MIGRATION
    //=========================================================
    // php artisan migrate

    //=========================================================
    // ROLLBACK DE MIGRATION
    //=========================================================
    // prp artisan migrate:rollback

    //=========================================================
    // ROLLBACK DE TODAS AS MIGRATIONS
    //=========================================================
    // php artisan migrate:reset

    //=========================================================
    // ADICIONAR UMA COLUNA EM UMA TABELA EXISTENTE
    //=========================================================
    // php artisan make:migration add_picture_products_table
    // na migration havera mais instruções

    //=========================================================
    // MUDAR O TIPO DE UMA COLUNA DA TABELA
    //=========================================================
    // php artisan make:migration change_description_products_table
    // na migration havera mais instruções
