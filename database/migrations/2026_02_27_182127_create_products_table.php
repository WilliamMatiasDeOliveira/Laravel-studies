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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string("name", 100);
            $table->text("description")->nullable();
            $table->decimal("price", 10, 2);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
