<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Juguete extends Model
{
    protected $table = "juguetes";

    protected $fillable = [
        'sku',
        'codigo_barras',
        'nombre',
        'stock',
        'precio',
        'impuestos',
        'price_id',
        'status'
    ];

    protected $hidden = [
        'created_at',
        'updated_at'
    ];

}
