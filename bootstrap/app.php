<?php

use App\Http\Middleware\EndMiddleware;
use App\Http\Middleware\OutraMiddleware;
use App\Http\Middleware\StartMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //Adicionar as middlewares que serão carregadas globalmente ou seja para todas as rotas

        // metodo prepend() carrega a middleware antes do controller
        // $middleware->prepend([StartMiddleware::class]);

        // metodo append carrega a midleware depois do controller
        // $middleware->append([EndMiddleware::class]);

        // definir grupos de middleware
        $middleware->prependToGroup("rodar_antes", [StartMiddleware::class, OutraMiddleware::class]);
        $middleware->appendToGroup("rodar_depois", [EndMiddleware::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
