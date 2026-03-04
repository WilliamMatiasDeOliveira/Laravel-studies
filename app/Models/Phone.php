<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Phone extends Model
{
    // USAR SEMPRE O NOME DA TABELA, POIS O LARAVEL ESPERA QUE SEJA ASSIM
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
