<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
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
    public function up(): void
    {
        Schema::table("products", function(Blueprint $table){
            // com esta instrução a coluna description da tabela products
            // tera o tipo alterado de TEXT para STRING
            // importante : ter a instrução ->change()
            $table->string("description", 255)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table("products", function(Blueprint $table){
            // se for rodado um rollback a coluna description volta a ter o tipo TEXT
            $table->text("description")->nullable()->change();
        });
    }
};
