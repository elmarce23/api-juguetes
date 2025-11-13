<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PagoStripe extends Model
{
    protected $table = "pagos_stripe";

    protected $fillable = [
        'venta_id',,
        'payment_link',
        'total',
        'fecha_pago',
        'stripe_id',
        'stripe_status'
    ];

}
