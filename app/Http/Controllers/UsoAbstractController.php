<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UsoAbstractController extends Controller
{
    public function transformToLower($txt): string
    {
        // metodo herdado do meu abstract controller
        return $this->clearToUppercaseString($txt);
    }
}
