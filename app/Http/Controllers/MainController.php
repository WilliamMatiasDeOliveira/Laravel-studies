<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class MainController extends Controller
{
    public function createProduct()
    {
        // INSERT INTO products (name, price) VALUES ("Product 1", 100);

        // METODO1 INSTANCIANDO O OBJETO E DEPOIS SALVANDO
        // $product = new Product();
        // $product->product_name = "Product 1";
        // $product->price = 100;
        // $product->save();
        // return "Product created successfully!";

        // METODO2 USANDO O MÉTODO CREATE
        // para usar o método create é necessário definir a propriedade $fillable no model
        // protected $fillable = ["product_name", "price"];
        // Product::create([
        //     "product_name" => "Product 1",
        //     "price" => 100
        // ]);
        // return "Product created successfully!";

        // METODO3 USANDO O MÉTODO INSERT
        // Este método não insere created_at e updated_at automaticamente, então é necessário definir os valores manualmente
        // Product::insert([
        //     "product_name" => "Product 3",
        //     "price" => 120
        // ]);
        // return "Product created successfully!";
    }

    public function updateProduct()
    {

        // MÉTODO1 USANDO O MÉTODO SAVE
        // $product = Product::find(10);// SELECT * FROM products WHERE id = 10;
        // $product->product_name = "Updated Product";
        // $product->price = 150;
        // $product->save(); // UPDATE products SET product_name = "Updated Product", price = 150 WHERE id = 10;
        // return "Product updated successfully!";

        // METODO2 ATUALIZA SE EXISTIR OU CRIA UM NOVO REGISTRO SE NÃO EXISTIR
        // Product::updateOrCreate(
        //     ["product_name" => "Updated Product2"],
        //     ["price" => 150]
        // );
        // return "Product updated successfully!";

        // METODO3 USANDO O MÉTODO UPDATE
        // Product::where("id", 10)->update([
        //     "product_name" => "Updated Product3",
        //     "price" => 150
        // ]);
        // return "Product updated successfully!";
    }

    public function deleteProduct()
    {
        /*
            PARA USAR O SOFT DELETES É NECESSÁRIO USAR useSoftDelets NO MODEL
            E DEFINIR A COLUNA deleted_at NA TABELA
        */

        // MÉTODO1 USANDO O MÉTODO DELETE
        // $product = Product::find(10);
        // $product->delete(); // DELETE FROM products WHERE id = 10;
        // return "Product deleted successfully!";

        // MÉTODO2 USANDO O MÉTODO DESTROY
        // Product::destroy(10); // DELETE FROM products WHERE id = 10;
        // Product::destroy(10, 20); // DELETE FROM products WHERE id IN (10, 20);
        // product::destroy([10, 20]); // DELETE FROM products WHERE id IN (10, 20);
        // return "Product deleted successfully!";

        // MÉTODO3 USANDO O MÉTODO DELETE COM WHERE
        // Product::where("id", 10)->delete(); // DELETE FROM products WHERE id = 10;
        // return "Product deleted successfully!";

        // RECUPERAR TODOS OS PRODUTOS DELETADOS COM SOFTDELETES
        // $deletedProducts = Product::onlyTrashed()->get(); // SELECT * FROM products WHERE deleted_at IS NOT NULL;
        // RECUPERAR UM PRODUTO DELETADO PELO ID
        // $deletedProduct = Product::withTrashed()->find(10);
        // $product->restore();
        // return $deletedProducts;

        // MÉTODO5 USANDO O MÉTODO TRUNCATE PARA DELETAR TODOS OS REGISTROS DA TABELA
        // Product::truncate(); // DELETE FROM products;
        // return "All products deleted successfully!";

        // MÉTODO6 USANDO O MÉTODO FORCEDELETE PARA DELETAR UM REGISTRO PERMANENTEMENTE, MESMO QUE O MODELO USE SOFT DELETES
        // $product = Product::find(10);
        // $product->forceDelete(); // DELETE FROM products WHERE id = 10;
        // return "Product deleted permanently!";

        // REMOVER TODOS OS PRODUTOS COM PREÇO >= A 70
        // Product::where("price", ">=", 70)->delete(); // UPDATE products SET deleted_at = CURRENT_TIMESTAMP WHERE price >= 70;
        // return "Products with price greater than or equal to 70 deleted successfully!";


    }
}
