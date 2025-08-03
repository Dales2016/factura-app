<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Factura;

class FacturaController extends Controller
{
    public function index()
    {
        return view('factura');
    }

    public function calcular(Request $request)
    {
        $request->validate([
            'cliente' => 'required',
            'producto' => 'required',
            'cantidad' => 'required|numeric',
            'precio' => 'required|numeric',
        ]);

        $cliente = $request->cliente;
        $producto = $request->producto;
        $cantidad = $request->cantidad;
        $precio = $request->precio;
        $iva = $request->iva ?? 12;

        $subtotal = $cantidad * $precio;
        $monto_iva = $subtotal * ($iva / 100);
        $total = $subtotal + $monto_iva;

        // Guardar en la base de datos
        Factura::create([
            'cliente' => $cliente,
            'producto' => $producto,
            'cantidad' => $cantidad,
            'precio' => $precio,
            'iva' => $iva,
            'subtotal' => $subtotal,
            'monto_iva' => $monto_iva,
            'total' => $total,
        ]);

        return view('resultado', compact('cliente', 'producto', 'cantidad', 'precio', 'subtotal', 'iva', 'monto_iva', 'total'));
    }

    // NUEVO MÉTODO: muestra todas las facturas registradas
    public function mostrar()
    {
        $facturas = Factura::all();
        return view('facturas', compact('facturas'));
    }
}