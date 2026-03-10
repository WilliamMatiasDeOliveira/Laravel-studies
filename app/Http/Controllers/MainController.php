<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MainController extends Controller
{
    public function novaPagina()
    {
        return view("nova-pagina");
    }

    public function testes(Request $request)
    {
        // Dados do usuario autenticado

        // capturar o id do usuario logado
        $id = Auth::user()->id;
        // ou $id = $request->user()->id;

        // capturar p email do usuario logado
        $email = Auth::user()->email;
        // ou $email = $request->user()->email;

    }

    public function novaPaginaPublica()
    {
        return view("nova-pagina-publica");
    }
}
