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
        $cliente = $request->input("cliente");
        $producto = $request->input("producto");
        $cantidad = (float) $request->input("cantidad");
        $precio = (float) $request->input("precio");
        $iva = $request->input("iva") !== null ? (float) $request->input("iva") : 12.0;

        $subtotal = $cantidad * $precio;
        $valor_iva = $subtotal * ($iva / 100);
        $total = $subtotal + $valor_iva;

        return view("factura_resultado", compact("cliente", "producto", "cantidad", "precio", "subtotal", "iva", "valor_iva", "total"));
        // Lógica se agregará luego
    }
}
