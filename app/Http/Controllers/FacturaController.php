<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use App\Models\Cliente;
use App\Models\DetalleFactura;
use App\Models\Factura;
use App\Models\FormaPago;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FacturaController extends Controller
{
    const IGV = 0.18;

    public function index()
    {
        $facturas = Factura::with(['cliente', 'formaPago'])
            ->orderByDesc('fecha_facturacion')
            ->orderByDesc('num_factura')
            ->get();

        return view('facturas.index', compact('facturas'));
    }

       public function create()
    {
        $articulos = Articulo::where('stock', '>', 0)
            ->orderBy('descripcion')
            ->get()
            ->map(function ($a) {
                return [
                    'id' => $a->id_articulo,
                    'nombre' => $a->descripcion,
                    'precio' => $a->precio_venta,
                    'stock' => $a->stock,
                ];
            })
            ->values();

        return view('facturas.create', [
            'clientes' => Cliente::orderBy('apellidos')->get(),
            'formas' => FormaPago::all(),
            'articulos' => $articulos,
            'siguiente' => $this->siguienteNumero(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'cod_cliente' => 'required|exists:cliente,documento',
            'cod_formapago' => 'required|exists:forma_de_pago,id_formapago',
            'nombre_empleado' => 'required|max:30',
            'items' => 'required|array|min:1',
            'items.*.cod_articulo' => 'required|exists:articulo,id_articulo',
            'items.*.cantidad' => 'required|integer|min:1',
        ], [
            'items.required' => 'Agrega al menos un artículo a la factura.',
        ]);

        try {
            $numero = DB::transaction(function () use ($request) {
                // Agrupar por artículo por si se repite en varias filas
                $cantidades = [];
                foreach ($request->items as $item) {
                    $id = (int) $item['cod_articulo'];
                    $cantidades[$id] = ($cantidades[$id] ?? 0) + (int) $item['cantidad'];
                }

                $numero = $this->siguienteNumero();
                $subtotal = 0;
                $lineas = [];

                foreach ($cantidades as $id => $cant) {
                    $articulo = Articulo::lockForUpdate()->find($id);

                    if ($articulo->stock < $cant) {
                        throw new \Exception("Stock insuficiente de \"{$articulo->descripcion}\": disponible {$articulo->stock}, solicitado {$cant}.");
                    }

                    $totalLinea = $articulo->precio_venta * $cant;
                    $subtotal += $totalLinea;
                    $lineas[] = [$articulo, $cant, $totalLinea];
                }

                $iva = round($subtotal * self::IGV);
                $total = $subtotal + $iva;

                Factura::create([
                    'num_factura' => $numero,
                    'cod_cliente' => $request->cod_cliente,
                    'nombre_empleado' => $request->nombre_empleado,
                    'fecha_facturacion' => now()->format('Y-m-d'),
                    'cod_formapago' => $request->cod_formapago,
                    'total_factura' => $total,
                    'iva' => $iva,
                ]);

                foreach ($lineas as [$articulo, $cant, $totalLinea]) {
                    DetalleFactura::create([
                        'cod_factura' => $numero,
                        'cod_articulo' => $articulo->id_articulo,
                        'cantidad' => $cant,
                        'total' => $totalLinea,
                    ]);

                    $articulo->stock -= $cant;
                    $articulo->save();
                }

                return $numero;
            });
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('facturas.show', $numero)->with('ok', 'Factura generada correctamente.');
    }

    public function show($numero)
    {
        $factura = Factura::with(['cliente', 'formaPago', 'detalles.articulo'])->findOrFail($numero);
        $subtotal = $factura->total_factura - $factura->iva;

        return view('facturas.show', compact('factura', 'subtotal'));
    }

        public function pdf($numero)
    {
        $factura = Factura::with(['cliente', 'formaPago', 'detalles.articulo'])->findOrFail($numero);
        $subtotal = $factura->total_factura - $factura->iva;

        return Pdf::loadView('facturas.pdf', compact('factura', 'subtotal'))
            ->download('factura-' . $factura->num_factura . '.pdf');
    }

    private function siguienteNumero(): string
    {
        $max = Factura::max(DB::raw('CAST(num_factura AS UNSIGNED)')) ?? 0;

        return str_pad($max + 1, 6, '0', STR_PAD_LEFT);
    }
}
