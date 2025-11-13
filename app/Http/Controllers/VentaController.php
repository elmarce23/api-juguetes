<?php

namespace App\Http\Controllers;

use App\Models\Juguete;
use App\Models\Venta;
use Illuminate\Http\Request;

class VentaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "cliente" => "required|string",
            'productos' => 'required|array',
            'productos.*.producto_id' => 'required|numeric|exists:juguetes,id',
            'productos.*.cantidad' => 'required|numeric|min:1'
        ]);

        $cliente = $request->cliente;
        $productos = $request->productos;
        $juguetes_id = array_column($productos, 'producto_id');

        $juguetes = Juguete::whereIn('id', $juguetes_id)->get();

        $subtotal = $juguetes->sum('precio');
        $impuestos = $juguetes->sum('impuestos');

        $create = [
            'nombre_cliente' => $cliente,
            'total_productos' => $juguetes->count(),
            'subtotal' => $subtotal,
            'impuestos' => $impuestos,
            'total' => $subtotal + $impuestos,
            'status' => 'pendiente'
        ];

        $venta = Venta::create($create);

        foreach ( $productos as $prod ) {
            $venta->detalles()->create([
                'producto_id' => $prod['producto_id'],
                'cantidad' => $prod['cantidad']
            ]);
        }

        $data = [
            'venta' => $venta
        ];

        return response()->json(compact('data'), 200);
    }

    /**
     * Display the specified resource.
     */
    public function show($venta_id)
    {
        $venta = Venta::find($venta_id);
        $data = [
            'venta' => $venta
        ];
        
        return response()->json(compact('data'), 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Venta $venta)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Venta $venta)
    {
        //
    }
}
