<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetallesVenta extends Model
{
    protected $table = "detalles_ventas";

    protected $fillable = [
        'venta_id',
        'producto_id',
        'cantidad'
    ];

    public function venta(){
        $this->belongsTo(Venta::class);
    }

    public function producto(){
        $this->belongsTo(Juguete::class);
    }

}
