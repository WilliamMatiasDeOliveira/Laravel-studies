<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index()
    {

        // BUSCANDO PRODUTOS COM O PREÇO MAIOR QUE 40
        // $products = Product::where('price', '>', 40)
        //                     ->get() // busca todas as correspondencias
        //                     ->toArray();

        // BUSCANDO PRODUTOS COM O PREÇO MAIOR QUE 40 MAIS SOMENTE O PRIMEIRO RESULTADO
        // $products = Product::where('price', '>', 40)
        //                     ->first() // busca somente a primeira correspondencia
        //                     ->toArray();

        // BUSCAR O PRIMEIRO RESULTADO MAIS SE NÃO ENCONTRAR NENHUM RESULTADO, RETORNAR UM ARRAY VAZIO
        // $products = Product::where('price', '>', 40)
        //                     ->firstOr(function(){
        //                         return [];
        //                         // return "Não existe";
        //                     }) // busca somente a primeira correspondencia ou retorna um array vazio
        //                     ->toArray();

        // BUSCA O PRIMEIRO OU EXECUTA UMA AÇÃO CASO NÃO ENCONTRE NENHUM RESULTADO
        // $product = Product::findOr(7, function () {
        //     echo "Produto não encontrado";
        // });
        // if ($product) {
        //     echo "Produto encontrado : <br>";
        //     echo $product->product_name;
        // }

        // PARAR A EXECUÇÃO DO CODIGO CASO O PRODUTO NÃO SEJA ENCONTRADO
        // caso falhar sera apresentado a pagina 404 not found
        // $product = Product::findOrFail(720);
        // echo "<pre>";
        // echo "Produto encontrado : <br>";
        // echo $product->product_name;

        // ALTERAR UM DADO APENAS EM TEMPO DE EXECUÇÃO NÃO ALTERANDO NO BANCO DE DADOS
        // $product = Product::find(7);
        // echo "Valor do banco : $product->price <br>";
        // $product->price = 100;
        // echo "Valor alterado em tempo de execução : $product->price <br>";
        // // voltar o price para o valor original
        // $product->refresh();
        // echo "Valor após o refresh : $product->price <br>";

        // FUNÇÕES DE BUSCAS DE AGREGAÇÃO
        // $total_counts = Product::count(); // conta o total de registros
        // $product_max_price = Product::max('price'); // busca o valor máximo do campo
        // $product_min_price = Product::min('price'); // busca o valor mínimo do campo
        // $product_avg_price = Product::avg('price'); // busca o valor médio do campo
        // $product_sum_price = Product::sum('price'); // soma o valor do campo
        // $results = [
        //     "total_counts" => $total_counts,
        //     "product_max_price" => $product_max_price,
        //     "product_min_price" => $product_min_price,
        //     "product_avg_price" => $product_avg_price,
        //     "product_sum_price" => $product_sum_price
        // ];
        // echo "<pre>";
        // print_r($results);



    }
}
