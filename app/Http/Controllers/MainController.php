<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
    public function mostrarValor($parametro)
    {
        return "O valor do parâmetro é: " . $parametro;
    }

    public function mostrarValores($parametro1, $parametro2)
    {
        return "os valores são : $parametro1 e o $parametro2";
    }

    public function mostrarValorOpcional($valor = null)
    {
        return "O valor opcional é $valor";
    }

    public function mostrarValorObrigatorioOuOpcional($valor1, $valor2 = null)
    {
        return "O valor obrigatorio é : $valor1 e o opcional é $valor2";
    }

    public function mostrarPost($user_id, $post_id)
    {
        echo "O user ID é $user_id e o post ID é $post_id";
    }

    public function routePrefixes1(){
        echo "estou sendo acessado por uma rota com prefixo /admin/user1";
    }

     public function routePrefixes2(){
        echo "estou sendo acessado por uma rota com prefixo /admin/user2";
    }

     public function routePrefixes3(){
        echo "estou sendo acessado por uma rota com prefixo /admin/user3";
    }

    public function rotasComMiddleware(){
        return "Eu sou um metodo que fui acessado atraves de uma rota que esta em um grupo com middleware";
    }

     public function rotasComMiddleware2(){
        return "Eu sou um metodo que fui acessado atraves de uma rota que esta em um grupo com middleware";
    }
}
