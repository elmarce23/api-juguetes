<?php

namespace App\Http\Controllers;

use App\Models\Juguete;
use App\Services\StripeService;
use Illuminate\Http\Request;

class JugueteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productos = Juguete::all();

        $data = [
            'productos' => $productos
        ];

        return response()->json(compact('data'), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'sku' => 'required|string',
            'codigo_barras' => 'required|string',
            'nombre' => 'required|string',
            'stock' => 'nullable|numeric|min:1',
            'precio' => 'required|numeric|min:0.01',
        ]);

        $status = "pendiente";
        $impuestos = $request->precio * 0.16;

        $create = [
            'sku' => $request->sku,
            'codigo_barras' => $request->codigo_barras,
            'nombre' => $request->nombre,
            'stock' => $request->stock ?? 0,
            'precio' => $request->precio,
            'impuestos' => $impuestos,
            'status' => $status
        ];

        $producto = Juguete::create($create);

        $price = (new StripeService())->createProduct($producto);

        $producto->price_id = $price->id;
        $producto->save();
        $producto->refresh();

        $data = [
            'producto' => $producto
        ];

        return response()->json(compact('data'), 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(Juguete $juguete)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Juguete $juguete)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Juguete $juguete)
    {
        //
    }
}
