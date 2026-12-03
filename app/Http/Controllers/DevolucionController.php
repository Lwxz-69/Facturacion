<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use App\Models\DetalleFactura;
use App\Models\Devolucion;
use App\Models\Factura;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DevolucionController extends Controller
{
    public function index()
    {
        $devoluciones = Devolucion::with('articulo')
            ->orderByDesc('fecha_devolucion')
            ->get();

        return view('devoluciones.index', compact('devoluciones'));
    }

    public function create()
    {
        $facturas = Factura::with('cliente')->orderByDesc('num_factura')->get();

        return view('devoluciones.create', compact('facturas'));
    }

    // Devuelve en JSON los artículos de una factura (para el desplegable)
    public function detallesDeFactura($numero)
    {
        $detalles = DetalleFactura::with('articulo')
            ->where('cod_factura', $numero)
            ->get()
            ->map(function ($d) use ($numero) {
                $yaDevuelto = Devolucion::where('cod_detallefactura', $numero)
                    ->where('cod_detallearticulo', $d->cod_articulo)
                    ->exists();

                return [
                    'id' => $d->cod_articulo,
                    'nombre' => $d->articulo->descripcion ?? '',
                    'cantidad' => $d->cantidad,
                    'devuelto' => $yaDevuelto,
                ];
            })
            ->values();

        return response()->json($detalles);
    }

    public function store(Request $request)
    {
        $request->validate([
            'cod_factura' => 'required|exists:factura,num_factura',
            'cod_articulo' => 'required|exists:articulo,id_articulo',
            'motivo' => 'required|max:15',
            'cantidad' => 'required|integer|min:1',
        ]);

        $detalle = DetalleFactura::where('cod_factura', $request->cod_factura)
            ->where('cod_articulo', $request->cod_articulo)
            ->first();

        if (!$detalle) {
            return back()->withInput()->with('error', 'Ese artículo no pertenece a la factura seleccionada.');
        }

        $existe = Devolucion::where('cod_detallefactura', $request->cod_factura)
            ->where('cod_detallearticulo', $request->cod_articulo)
            ->exists();

        if ($existe) {
            return back()->withInput()->with('error', 'Ya existe una devolución de este artículo en esa factura.');
        }

        if ($request->cantidad > $detalle->cantidad) {
            return back()->withInput()->with('error', "No puedes devolver más de lo comprado ({$detalle->cantidad}).");
        }

        DB::transaction(function () use ($request) {
            Devolucion::create([
                'cod_detallefactura' => $request->cod_factura,
                'cod_detallearticulo' => $request->cod_articulo,
                'motivo' => $request->motivo,
                'fecha_devolucion' => now()->format('Y-m-d'),
                'cantidad' => $request->cantidad,
            ]);

            $articulo = Articulo::lockForUpdate()->find($request->cod_articulo);
            $articulo->stock += (int) $request->cantidad;
            $articulo->save();
        });

        return redirect()->route('devoluciones.index')->with('ok', 'Devolución registrada y stock repuesto.');
    }
}
