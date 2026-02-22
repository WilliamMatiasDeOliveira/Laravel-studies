<?php

use App\Http\Controllers\Controller;
use App\Http\Controllers\MainController;
use App\Http\Controllers\RouteController;
use App\Http\Middleware\ApenasAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// acessada apenas pelo verbo http get
Route::get("/rota", [Controller::class, "metodo"]);

// acessada por um conjunto de verbos http
Route::match(["get", "post", "patch", "put", "delete"], "/rota2", [Controller::class, "metodo"]);

// acessada por qualquer verbo http
Route::any("/qualquer-verbo", [Controller::class, "metodo"]);

// toda vez que for enviado para esta rota ele vai redirecionar para a rota nova
Route::redirect("/rota-antiga", "/rota-nova");

// toda vez que for enviado para esta rota ele vai redirecionar para a rota nova
// e muda o status de 301 para 302
// code 301 é temporario e code 302 é permanente
Route::permanentRedirect("/rota-antiga2", "/rota-nova2");

// retorna uma view sem dados
Route::view("/rota", "view");

// retorna uma view com dados
// receber a variavel na rota if(!empty($nome)) { echo $nome; }
// receber em blade @if(!empty($nome)) {{ $nome }} @endif
Route::view("/rota3", "view", ["nome" => "william"]);

// =============================================
// ROUTE PARAMETROS
// =============================================


// http://127.0.0.1:8000/rota/parametro
// envia um valor para a rota, e esse valor é recebido como parametro na função do controller
Route::get("/rota4/{parametro}", [MainController::class, "mostrarValor"]);

// http://127.0.0.1:8000/rota/parametro1/parametro2
// envia dois valores para a rota, e esses valores é recebido como parametros na função do controller
Route::get("rota5/{parametro1}/{parametro2}", [MainController::class, "mostrarValores"]);

// passar um parametro opcional
Route::get("rota6/{valor?}", [MainController::class, "mostrarValorOpcional"]);

// passar um parametro obrigatorio e um opcional
Route::get("/rota7/{valor1}/{valor2?}", [MainController::class, 'mostrarValorObrigatorioOuOpcional']);

// outra forma de declaração
Route::get("rota8/{user_id}/posts/{post_id}", [MainController::class, "mostrarPost"]);


// =============================================
// ROUTE PARAMETROS COM RESTRIÇÃO
// =============================================

// esta rota restringe o parametro a numeros inteiros
Route::get("/exp1/{valor}", function($valor){
    echo $valor;
})->where("valor", "[0-9]+"); // numeros de 0 a 9 com 1 ou mais digitos

// esta rota restringe o parametro a um valor alfa numerico
Route::get("/exp2/{valor}", function($valor){
    echo $valor;
})->where("valor", "[A-Za-z0-9]+"); // letras maiusculas e minusculas, numeros de 0 a 9 contendo 1 ou mais digitos

// restringindo mais de um parametro
Route::get("/exp3/{valor1}/{valor2}", function($valor1, $valor2){
    echo "$valor1 e $valor2";
})->where([
    "valor1" => "[A-Za-z]+",// apenas string
    "valor2" => "[0-9]+" // apenas numeros
]);

// =============================================
// ROTAS NOMEADAS
// =============================================

// as rotas nomeadas podem ser acessadas atraves do name da rota
// como no exemplo a seguir
Route::get("/route-named", function(){
    return "Rota nomeada";
})->name("rota-nomeada");

Route::get("/rota-referencia", function(){
    return redirect()->route("rota-nomeada");
});

// =============================================
// ROTAS COM PREFIXO
// =============================================
// estas rotas deverão ser acessadas sempre passando primeiro o prefixo
// http://127.0.0.1:8000/admin/user1
Route::prefix("/admin")->group(function(){
    Route::get("/user1", [MainController::class, "routePrefixes1"]);
    Route::get("/user2", [MainController::class, "routePrefixes2"]);
    Route::get("/user3", [MainController::class, "routePrefixes3"]);
});

// =============================================
// ROTAS COM MIDLEWARE
// =============================================
// primeiro iremos criar a middleware
// php artisan make:middleware ApenasAdmin
Route::get("/admin/only", function(){
    echo "apenas admin";
})->middleware(ApenasAdmin::class);

// ======= GRUPOS DE MIDDLEWARE ================
Route::middleware(ApenasAdmin::class)->group(function(){
    Route::get("/rotas-com-middleware", [MainController::class, "rotasComMiddleware"]);
    Route::get("/rotas-com-middleware2", [MainController::class, "rotasComMiddleware2"]);
});

// =============================================
// ROTAS COM CONTROLLER
// =============================================
Route::controller(RouteController::class)->group(function(){
    Route::get("/user/new", "new");
    Route::get("/user/edit", "edit");
    Route::get("/user/delete", "delete");
});

// =============================================
// ROTA DEFAULT (FALLBACK)
// =============================================
// caso uma rota não seja encontrada retorna esta como padrao
Route::fallback(function(){
    echo "ROTA NÃO ENCONTRADA";
});




