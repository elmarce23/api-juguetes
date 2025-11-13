<?php

namespace App\Services;

use App\Models\Juguete;
use App\Models\PagoStripe;
use App\Models\Venta;
use Stripe\StripeClient;

class StripeService {
    
    private $key;
    public StripeClient $client;

    public function __construct() {
        $this->key = config('services.stripe.secret_key');
        $this->client = new StripeClient($this->key);
    }

    public function createProduct(Juguete $juguete){
        $price = $this->client->prices->create([
            'currency' => 'mxn',
            'unit_amount' => 1000,
            'product_data' => ['name' => $juguete->nombre],
        ]);

        return $price;
    }

    public function createPaymentLink(Venta $venta){
        $line_items = [];
        $detalles = $venta->detalles;
        foreach ( $detalles as $detalle ) {
            $line_items[] = [
                'price' => $detalle->producto->price_id,
                'quantity' => $detalle->cantidad
            ];
        }

        $paymentLink = $this->client->paymentLinks->create([
            'line_items' => $line_items,
            'metadata' => [
                'venta_id' => $venta->id
            ]
        ]);

        $pago = PagoStripe::create([
            'venta_id' => $venta->id,
            'payment_link' => $paymentLink->url,
            'total' => $venta->total,
            'fecha_pago' => null,
            'stripe_id' => $paymentLink->id,
            'stripe_status' => "pendiente"
        ]);

        return $pago;
    }

}