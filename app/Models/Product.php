<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    // 1 PRODUTO PODE TER SIDO COMPRADO POR VARIOS CLIENTES
    public function clients(): BelongsToMany
    {
        // SEGUINDO O PADRÃO DO LARAVEL FICARIA ASSIM
            // return $this->belongsToMany(Product::class);
        // NESTE CASO TIVEMOS QUE ESPECIFICAR O NOME DA TABELA INTERMEDIARIA, POIS O LARAVEL
        // ESPERAVA QUE O NOME DA TABELA FOSSE client_product
        // SEMPRE NO SINGULAR E EM ORDEM ALFABETICA
        return $this->belongsToMany(Client::class, 'orders', 'product_id', 'client_id');
    }
}
