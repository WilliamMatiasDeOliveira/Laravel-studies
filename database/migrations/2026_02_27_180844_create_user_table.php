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
        Schema::create('user', function (Blueprint $table) {
            $table->id(); // cria um id primary key autoincremente
            $table->string("username", 100)->nullable(); //permite o campo a ser nulo
            $table->string("password", 255);
            $table->boolean("active")->default(true); // seta um valor padrão para a coluna
            $table->timestamps(); //cria o created_at e o updated_at
            $table->softDeletes(); //cria a coluna bdeleted_at

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user');
    }
};
