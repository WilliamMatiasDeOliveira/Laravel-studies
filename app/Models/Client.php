<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Client extends Model
{
    // USAR SEMPRE O NOME DA TABELA, POIS O LARAVEL ESPERA QUE SEJA ASSIM
    // UN CLIENTE TEM 1 TELEFONE
    public function phone(): HasOne
    {
        return $this->hasOne(Phone::class);
    }

    // USAR SEMPRE O NOME DA TABELA, POIS O LARAVEL ESPERA QUE SEJA ASSIM
    // UM CLIENTE PODE TER VÁRIOS TELEFONES
    public function phones(): HasMany
    {
        return $this->hasMany(Phone::class);
    }

    // UM CLIENTE PODE TER COMPRADO VARIOS PRODUTOS
    public function products(): BelongsToMany
    {
        // SEGUINDO O PADRÃO DO LARAVEL FICARIA ASSIM
            // return $this->belongsToMany(Product::class);
        // NESTE CASO TIVEMOS QUE ESPECIFICAR O NOME DA TABELA INTERMEDIARIA, POIS O LARAVEL
        // ESPERAVA QUE O NOME DA TABELA FOSSE client_product
        // SEMPRE NO SINGULAR E EM ORDEM ALFABETICA
        return $this->belongsToMany(Product::class, "orders", "client_id", "product_id");
    }
}
