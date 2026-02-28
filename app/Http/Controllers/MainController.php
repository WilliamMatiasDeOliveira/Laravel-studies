<?php

namespace App\Http\Controllers;

use App\Models\ModelComNomeDiferenteDaTabela;
use App\Models\Product;
use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index(){
        // $products = Product::all();//formato de objeto
        // $products = Product::all()->toArray();//formato de array associativo

        // ===========================================================================
        // TRABALHANDO COM OBJETOS
        // ===========================================================================

        // apresentar o nome dos produtos em formato de objeto
        // foreach($products as $product){
        //     echo $product->name . "<br>";
        // }

        // apresentar o primeiro item do meu objeto
        // echo $products[0]->name;

        // ===========================================================================
        // TRABALHANDO COM ARRAY ASSOCIATIVO
        // ===========================================================================

        // apresentar o nome dos produtos em formato de array associativo
        // foreach($products as $product){
        //     echo $product['name'] . "<br>";
        // }

        // apresentar o primeiro item do meu array associativo
        // echo $products[0]['name'];

        // apresentar os produtos ordenados em ordem alfabética
        // $products = Product::orderBy('name', 'asc')->get()->toArray();

        // buscar apenas os 3 primeiros produtos
        // $products = Product::take(3)->get()->toArray(); // ou
        // $products = Product::limit(3)->get()->toArray();

        // buscar um produto pelo id
        // $product = Product::find(7)->toArray();




    }

    public function testeModelComNomeDiferenteDaTabela(){
        $modelComNomeDiferenteDaTabela = ModelComNomeDiferenteDaTabela::all()->toArray();

        echo "<pre>";
        print_r($modelComNomeDiferenteDaTabela);
    }
}
