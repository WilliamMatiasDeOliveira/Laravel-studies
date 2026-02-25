<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        echo "listagem de clientes";
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        echo "Mostrar o form para criação de cliente";
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        echo "Gravar o cliente no banco";
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        echo "Mostrar um cliente especifico";
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        echo "Mostrar o formulario para editar um cliente";
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        echo "Atualizar no banco o cliente editado";
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        echo "Apagar um cliente";
    }
}
