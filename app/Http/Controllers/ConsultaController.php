<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use App\Models\Cliente;
use App\Models\Factura;
use Illuminate\Http\Request;

class ConsultaController extends Controller
{
    public function index(Request $request)
    {
        $cliente = $request->input('cliente');
        $desde = $request->input('desde');
        $hasta = $request->input('hasta');
        $limite = (int) $request->input('limite', 10);

        // Ventas filtradas por cliente y/o fechas
        $ventas = Factura::with(['cliente', 'formaPago'])
            ->when($cliente, fn($q) => $q->where('cod_cliente', $cliente))
            ->when($desde, fn($q) => $q->where('fecha_facturacion', '>=', $desde))
            ->when($hasta, fn($q) => $q->where('fecha_facturacion', '<=', $hasta))
            ->orderByDesc('fecha_facturacion')
            ->orderByDesc('num_factura')
            ->get();

        $totalVentas = $ventas->sum('total_factura');
        $totalIgv = $ventas->sum('iva');

        // Artículos con stock bajo
        $stockBajo = Articulo::with('proveedor')
            ->where('stock', '<=', $limite)
            ->orderBy('stock')
            ->get();

        return view('consultas.index', [
            'clientes' => Cliente::orderBy('apellidos')->get(),
            'ventas' => $ventas,
            'totalVentas' => $totalVentas,
            'totalIgv' => $totalIgv,
            'stockBajo' => $stockBajo,
            'cliente' => $cliente,
            'desde' => $desde,
            'hasta' => $hasta,
            'limite' => $limite,
        ]);
    }
}
