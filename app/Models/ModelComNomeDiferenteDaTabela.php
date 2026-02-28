<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelComNomeDiferenteDaTabela extends Model
{
    // aqui definimos o nome da tabela, pois o nome do model é diferente do nome da tabela
    protected $table = 'products';

    // definir a chave primária da tabela, caso ela seja diferente do padrão 'id'
    // protected $primaryKey = 'product_id';

    // para retirar o autoincremento da chave primária, caso ela seja diferente do padrão 'id' e não seja auto-incrementada
    // public $incrementing = false;

    // para definir uma chave proimaria que não seja um inteiro, como uma string, por exemplo
    // protected $keyType = 'string';

    // quando não for criado os timestamps 'created_at' e 'updated_at' na tabela, é necessário definir a propriedade $timestamps como false
    // public $timestamps = false;

    // alterar o formato da data e hora do created_at e updated_at, caso seja necessário
    // protected $dateFormat = 'Y-m-d H:i:s'; // formato padrão do Laravel
    // protected $dateFormat = 'U'; // formato de timestamp unix
    // protected $dateFormat = 'd-m-Y'; // formato de timestamp brasileiro

    // para usar outro nome no created_at e updated_at, caso seja necessário
    // const CREATED_AT = 'data_criacao';
    // const UPDATED_AT = 'data_atualizacao';

    // para definir uma conexão diferente do banco de dados, caso seja necessário
    // sendo necessario a definição da conexão no arquivo config/database.php
    // protected $connection = 'mysql2';
}
