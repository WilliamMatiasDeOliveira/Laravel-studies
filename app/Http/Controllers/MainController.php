<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class MainController extends Controller
{
    // metodo para uso de blade template
    // e envio de dados atraves de view
    public function showView(): View
    {
        // PASSANDO DADOS PARA O INTERIOR DE UMA VIEW

        // metodo 1
        // $data = [
        //     "nome"=>"william",
        //     "email"=>"email@email.com"
        // ];
        // return view("welcome", $data);

        // metodo 2
        // return view("welcome", [
        //     "nome"=>"william",
        //     "email"=>"email@email.com"
        // ]);

        // metodo 3
        // return view("welcome")
        //     ->with("nome", "william")
        //     ->with("email", "email@email.com");

        // metodo 4
        $nome = "william";
        $email = "email@email.com";
        return view("extends-data", compact("nome", "email"));
    }

    // metodo dedicado para exemplos de instruções blade
    public function showViewBlade(): View
    {
        // return view("blade-introduction", ["name" => "jhon doe", "value" => 100]);

        $data = [
            "value" => 100,
            "name" => "jhon doe",
            "citys" => ["new york", "los angeles", "chicago"],
            "names" => ["joão"],
            "indice" => 1

        ];
        return view("blade-introduction", $data);

        // enviar uma session
        // session(["data"=>$data]); comando para criar a session
        // return view("blade-introduction");

        // session()->forget('data') comando para limpar a session

    }
}
