<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FacturaController extends Controller
{
    public function index()
    {
        return view('factura');
    }

    public function calcular(Request $request)
{
    $cliente = $request->input('cliente');
    $producto = $request->input('producto');
    $cantidad = (float) $request->input('cantidad');
    $precio = (float) $request->input('precio');
    $iva = $request->input('iva') !== null ? (float) $request->input('iva') : 12;

    $subtotal = $cantidad * $precio;
    $valorIva = $subtotal * ($iva / 100);
    $total = $subtotal + $valorIva;

    return view('resultado', compact(
        'cliente', 'producto', 'cantidad', 'precio',
        'subtotal', 'iva', 'valorIva', 'total'
        ));
    }
}