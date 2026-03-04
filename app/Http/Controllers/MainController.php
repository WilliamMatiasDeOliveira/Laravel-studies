<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Phone;
use App\Models\Product;
use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index()
    {
        echo "relashionship";
    }

    // RELACIONAMENTO DE UM PARA UM
    public function oneToOne()
    {
        // BUSCAR O TELEFONE DO CLIENTE COM ID 12
        // $client1 = Client::find(12)->phone;
        // echo "Telefone do cliente com id : " . $client1->client_id . " é : " . $client1->phone_number;

        // BUSCAR TODOS OS DADOS DO CLIENTE E SEU TELEFONE
        // $client2 = Client::find(12);
        // echo "Cliente : " . $client2->client_name;
        // echo "<br>E-mail : " . $client2->email;
        // echo "<br>Telefone : " . $client2->phone->phone_number;

        // BUSCAR COM WITH PARA OTIMIZAR A CONSULTA
        // $client3 = Client::with('phone')->find(12);
        // echo "Cliente : " . $client3->client_name;
        // echo "<br>E-mail : " . $client3->email;
        // echo "<br>Telefone : " . $client3->phone->phone_number;

        /** ATENÇÃO ESTA IMPLEMENTAÇÃO É APENAS A TITULO DE CURIOSIDADE */
        /**POIS ESTA RELAÇÃO É DE UM CLIENTE POSSUE VARIOS TELEFONES */
        // $client4 = Client::with('phone')->get();
        // foreach ($client4 as $client) {
        //     echo "Cliente : " . $client->client_name;
        //     echo "<br>E-mail : " . $client->email;
        //     echo "<br>Telefone : " . $client->phone->phone_number;
        //     echo "<hr>";
        // }
        // AQUI TROUXE APENAS 1 TELEFONE PARA CADA CLIENTE, POIS A RELAÇÃO É DE UM PARA UM, MAS NA REALIDADE O CLIENTE PODE TER VÁRIOS TELEFONES, ENTÃO O CORRETO SERIA USAR UM RELACIONAMENTO DE UM PARA MUITOS (HASMANY) E NÃO UM PARA UM (HASONE)
    }

    // RELACIONAMENTO DE UM PARA MUITOS
    public function oneToMany()
    {

        // BUSCAR TODOS OS TELEFONES DO CLIENTE COM O ID 12
        // $client1 = Client::find(13);
        // $phones = $client1->phones;
        // echo "Cliente : " . $client1->client_name;
        // echo "<br>E-mail : " . $client1->email;
        // echo "<br>TELEFONES : <br>";
        // foreach ($phones as $phone) {
        //     echo "Telefone : " . $phone->phone_number;
        //     echo "<br>";
        // }
        // echo "<hr>";

        // PARA TODOS OS CLIENTES QUE TENHAM TELEFONES
        // $clients = Client::with("phones")->get();
        // foreach ($clients as $client) {
        //     echo "Nome : " . $client->client_name;
        //     echo "<br>E-mail : " . $client->email;
        //     echo "<h1>Telefones</h1>";
        //     foreach ($client->phones as $phone) {
        //         echo "Telefone : " . $phone->phone_number;
        //         echo "<br>";
        //     }
        //     echo "<hr>";
        // }
    }

    // BUSCAR UM CLIENTE ATRAVES DE SEU TELEFONE
    public function belongsTo()
    {
        // Esta relaçção no caso deve ser feita dentro do model dos telefones
        // Pois 1 telefone pertence a 1 cliente

        // $phone1 = Phone::find(12);
        // $cliente = $phone1->client;
        // echo "Telefone : " . $phone1->phone_number;
        // echo "<br>Cliente : " . $cliente->client_name;

        // UTILIZANDO O WITH PARA OTIMIZAR A CONSULTA
        // $phone2 = Phone::with('client')->find(10);
        // echo "Telefone : " . $phone2->phone_number;
        // echo "<br>Cliente : " . $phone2->client->client_name;

    }

    // UM CLIENTE TEM MUITOS PRODUTOS
    // E UM PRODUTO PODE PERTENCER A VARIOS CLIENTES
    public function manyToMany()
    {
        // BUSCAR 1 CLIENTE E TODOS OS PRODUTOS QUE ELE COMPROU
        // $client1 = Client::find(10);
        // $products = $client1->products;
        // echo "Cliente : " . $client1->client_name;
        // echo "<br>E-mail : " . $client1->email;
        // echo "<h4>Produtos</h4>";
        // foreach($products as $product){
        //     echo "Nome : " . $product->product_name;
        //     echo "<br>";
        //     echo "Preço : " . $product->price;
        //     echo "<hr>";
        // }

        // BUSCAR 1 PRODUTO E TODOS OS CLIENTES QUE COMPRARAM ELE
        // $product1 = Product::find(3);
        // $clients = $product1->clients;
        // echo "Produto : " . $product1->product_name;
        // echo "<br>Preço : " . $product1->price;
        // echo "<h4>Clientes</h4>";
        // foreach($clients as $client){
        //     echo "Nome : " ; $client->client_name;
        //     echo "<br>";
        //     echo "E-mail : " . $client->email;
        //     echo "<hr>";
        // }

    }

    // METODO COM QUERIES FAZER FILTROS NAS PESQUISAS
    public function queries()
    {
        // BUSCAR UM CLIENTE E SEUS TELEFONES
        // equivalencia em sql :
        //      SELECT c.client_name, p.phone_number
        //      FROM clients c
        //      INNER JOIN phones p ON p.client_id = c.id
        //      WHERE p.phone_number LIKE '8%';
        // APENAS OS TELEFONES QUE COMEÇAM COM O NUMERO 8
        // $cliente1 = Client::find(1);
        // $phones = $cliente1->phones()->where("phone_number", "like", "8%")->get();
        // echo "Cliente : " . $cliente1->client_name;
        // echo "<br>E-mail : " . $cliente1->email;
        // echo "<h4>Telefones</h4>";
        // foreach ($phones as $phone) {
        //     echo "Telefone : " . $phone->phone_number;
        //     echo "<br>";
        // }

        // BUSCAR TODOS OS PRODUTOS QUE 1 CLIENTE COMPROU
        // FILTRANDO POR PRODUTOS COM VALOR ACIMA DE 50
        // equivalencia em sql:
        //      SELECT p.*
        //      FROM products p
        //      INNER JOIN client_product cp ON cp.product_id = p.id
        //      WHERE cp.client_id = 20
        //      AND p.price > 50;
        // -----------------------------------------------------------------
        // $client2 = Client::find(20);
        // $products = $client2->products()
        //         ->where("price", ">", 50)
        //         ->orderBy("product_name")
        //         ->get();
        // echo "<span>Cliente : <span>" . $client2->client_name;
        // echo "<br>";
        // echo "<span>E-mail : <span>" . $client2->email;
        // echo "<h4>Produtos</h4>";
        // foreach ($products as $product) {
        //     echo "Nome : " . $product->product_name;
        //     echo "<br>";
        //     echo "Preço : " . $product->price;
        //     echo "<br>";
        //     echo "<hr>";
        // }
        // echo "<hr>";

        // NÃO APARECER NOMES REPETIDOS USANDO O METODO distinct()
        // $client3 = Client::find(10);
        // $products = $client3->products()
        //             ->where('price', '>', '20')
        //             ->orderBy("product_name")
        //             ->distinct() // o distinct garante 1 ocorrencia para cada produto
        //             ->get();
        // echo "Nome : " . $client3->client_name;
        // echo "<br>E-mail : " . $client3->email;
        // echo "<h4>Produtos</h4>";
        // foreach($products as $product){
        //     echo "Nome : " . $product->product_name;
        //     echo "<br>Preço : " . $product->price;
        //     echo "<br>";
        //     echo "<hr>";
        // }
    }

    // FAZENDO CONSULTAS AS TABELAS SEM RELACIONALAS
    // ESTE MÉTODO NÃO NECESSITA DE RELAÇÕES NOS MODELS
    // MAIS NESSECITA DAS RELAÇÕES NAS TABELAS
    public function noRelation()
    {
        // BUSCAR 1 CLIENTE E SEUS TELEFONES
        // $client = Client::find(2);
        // $phones = Phone::where("client_id", $client->id)->get();
        // echo "Nome : " . $client->client_name;
        // echo "<br>E-mail : " . $client->email;
        // echo "<h4>Telefones</h4>";
        // foreach($phones as $phone){
        //     echo $phone->phone_number;
        //     echo "<br>";
        //     echo "<hr>";
        // }
    }

    // UTILIZANDO O ELOQUENT COLLECTIONS
    public function collections()
    {
        // BUSCAR OS 5 PRIMEIROS CLIENTES DE UMA COLLECTION COM take()
        // $clients = Client::take(5)->get();

        // ADICIONAR COLUNAS AOS RESULTADOS COM append()
        // $clients = Client::take(5)->get();
        // $clients->each->append(['nome_cliente_maiusculas', 'dominio_email']);
        // foreach($clients as $client){
        //     $client->nome_cliente_maiusculas = strtoupper($client->client_name);
        //     // o metodo explode separa uma string no separador
        //     // transformando ela em um array de 2 posições
        //     $client->dominio_email = explode("@", $client->email)[1];
        // }
        // foreach($clients as $client){
        //     echo "Nome : " . $client->client_name;
        //     echo "<br>E-mail : " . $client->email;
        //     echo "<br>Nome Maiusculo : " . $client->nome_cliente_maiusculas;
        //     echo "<br>Dominio do email : " . $client->dominio_email;
        //     echo "<br>";
        //     echo "<hr>";
        // }

        // BUSCANDO OS 5 PRIMEIROS CLIENTES
        // E FILTRANDO POR UM NOME ESPECIFICO COM contains()
        // $client = Client::take(5)->get();
        // $result = $client->contains('client_name', "Laura Teresa Nunes");
        // echo $result;// retorna um booleano

        // MOSTRAR OQUE TEM NA COLEÇÃO 1 QUE NÃO TEM NA CLEÇÃO 2 COM diff()
        // $client1 = Client::take(5)->get();
        // $client2 = Client::take(3)->get();
        // $result = $client1->diff($client2)->toArray();
        // dd($result);

        // MOSTRAR OQUE TEM EM COMUM ENTRE DUAS COLEÇÕES COM intersect()
        // $client1 = Client::take(5)->get();
        // $client2 = Client::take(3)->get();
        // $result = $client1->intersect($client2)->toArray();
        // dd($result);

        // ESCONDER ALGUMAS COLUNAS DA TABELA CLIENTS COM setHidden OU makeHidden()
        // $clients = Client::take(15)->get();
        // $result = $clients->setHidden(["id", "created_at", "updated_at", "deleted_at"]);
        // echo "<pre>";
        // print_r($result->toArray());

        // MOSTRAR ALGUMAS COLUNAS DA MINHA TABELA COM setVisible()
        $client = Client::take(10)->get();
        $result = $client->setVisible(["client_name", "email"]);
        dd($result->toArray());
    }

    // UTILIZANDO SERIALIZATION
    public function serialization()
    {
        // TRANSFORMANDO COLEÇÕES EM ARRAY
        // $client = Client::take(10)->get()->toArray();
        // dd($client);

        // TRANSFORMAR COLEÇÕES EM JSON
        // $client = Client::take(10)->get()->toJson(JSON_PRETTY_PRINT);
        // dd($client);
    }
}
