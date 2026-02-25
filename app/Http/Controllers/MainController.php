<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

// controlador comum
class MainController extends Controller
{
    public function initMethod(): string
    {
        return "Metodo initMethod.";
    }

    public function viewPage(): View
    {
        return view("welcome");
    }
}
