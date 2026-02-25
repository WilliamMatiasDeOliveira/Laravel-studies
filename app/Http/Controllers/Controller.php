<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function clearToUppercaseString(string $palavra): string
    {
        return strtolower($palavra);
    }
}

