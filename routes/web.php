<?php

use App\Http\Controllers\MainController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view("welcome");
});

// BAIXAR O BREEZE : composer require laravel/breeze
// INSTALAR O BREEZE : php artisan breeze:install
// ADICIONAR COLUNAS EM : Database/seeders
// RODAR A SEEDER : php artisan db:seed --class=DatabaseSeeder
// PARA ACESSAR AS ROTAS CRIADAS PELO BREEZE : php artisan route:list
/**
 * Para trabalhar com envio de emails deve-se descomentar no model User
 *        // use Illuminate\Contracts\Auth\MustVerifyEmail;
 * E implementar a interface : implements MustVerifyEmail
 *    // class User extends Authenticatable implements MustVerifyEmail
 * Os emails serão guardados por padrão no log do .env
 *  MAIL_MAILER=log
 *  MAIL_SCHEME=null
 *  MAIL_HOST=127.0.0.1
 *  MAIL_PORT=2525
 *  MAIL_USERNAME=null
 *  MAIL_PASSWORD=null
 *  MAIL_FROM_ADDRESS="hello@example.com"
 *  MAIL_FROM_NAME="${APP_NAME}"
 *
 * Para acessar os logs estão em : storege/logs/laravel.log
 * Sera enviado um e-mail com um link de confirmação
 */


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get("/nova-pagina-publica", [MainController::class, "novaPaginaPublica"]);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

// ====================================================================
// ADICIONANDO UMA NOVA PAGINA
// ====================================================================
Route::middleware("auth")->group(function () {

    Route::get("/nova-pagina", [MainController::class, 'novaPagina'])->name("nova-pagina");
    Route::get("/testes", [MainController::class, 'testes'])->name('testes');
});
