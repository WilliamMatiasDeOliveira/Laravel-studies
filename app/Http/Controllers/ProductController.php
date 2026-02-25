<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        echo "listagem de produtos";
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        echo "Exibir formulario para criar produto";
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        echo "Gravar o produto no banco";
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        echo "Mostrar um produto especifico";
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        echo "Mostrar formulario editar produto";
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        echo "Atualizar o produto editado no banco";
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        echo "Deletar um produto";
    }
}
