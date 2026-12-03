<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use App\Models\Cliente;
use App\Models\Factura;
use App\Models\Proveedor;

class DashboardController extends Controller
{
    public function index()
    {
        $hoy = now()->format('Y-m-d');

        return view('dashboard', [
            'clientes' => Cliente::count(),
            'proveedores' => Proveedor::count(),
            'articulos' => Articulo::count(),
            'ventasHoy' => Factura::where('fecha_facturacion', $hoy)->sum('total_factura'),
            'facturasHoy' => Factura::where('fecha_facturacion', $hoy)->count(),
            'stockBajo' => Articulo::where('stock', '<=', 5)->count(),
            'ultimas' => Factura::with('cliente')->orderByDesc('num_factura')->limit(5)->get(),
        ]);
    }
}
