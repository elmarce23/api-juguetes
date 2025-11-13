<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table = "ventas";

    protected $fillable = [
        'nombre_cliente',
        'total_productos',
        'subtotal',
        'impuestos',
        'total',
        'status'
    ];

    public function detalles(){
        return $this->hasMany(DetallesVenta::class);
    }

}
