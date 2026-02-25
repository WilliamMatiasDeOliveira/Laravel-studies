<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// criação do controller php artisan make:controller SingleActionController --invokable
class SingleActionController extends Controller
{
    // controller que deve ter apenas um metodo publico
    public function __invoke(Request $request): void
    {
        echo "SingleActionController.";
        echo "<br>";
        echo $this->privateMethod();
    }

    // pode haver outros metodos privados
    private function privateMethod(): string
    {
        return "Methodo privado";
    }
}
