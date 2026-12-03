<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use App\Models\Proveedor;
use App\Models\TipoArticulo;
use Illuminate\Http\Request;

class ArticuloController extends Controller
{
    public function index()
    {
        $articulos = Articulo::with(['tipoArticulo', 'proveedor'])
            ->orderBy('descripcion')
            ->get();

        return view('articulos.index', compact('articulos'));
    }

    public function create()
    {
        return view('articulos.create', [
            'tipos' => TipoArticulo::all(),
            'proveedores' => Proveedor::orderBy('nombre_comercial')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'id_articulo' => 'required|integer|min:1|unique:articulo,id_articulo',
            'descripcion' => 'required|max:30',
            'precio_venta' => 'required|integer|min:0',
            'precio_costo' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'cod_tipo_articulo' => 'required|exists:tipo_articulo,id_tipoarticulo',
            'cod_proveedor' => 'required|exists:proveedor,no_documento',
        ]);

        $datos['fecha_ingreso'] = now()->format('Y-m-d');

        Articulo::create($datos);

        return redirect()->route('articulos.index')->with('ok', 'Artículo registrado correctamente.');
    }

    public function editStock(Articulo $articulo)
    {
        return view('articulos.stock', compact('articulo'));
    }

    public function updateStock(Request $request, Articulo $articulo)
    {
        $request->validate([
            'cantidad' => 'required|integer|min:1',
            'accion' => 'required|in:sumar,fijar',
        ]);

        if ($request->accion === 'sumar') {
            $articulo->stock += (int) $request->cantidad;
        } else {
            $articulo->stock = (int) $request->cantidad;
        }
        $articulo->save();

        return redirect()->route('articulos.index')->with('ok', 'Stock actualizado correctamente.');
    }
        public function edit(Articulo $articulo)
    {
        return view('articulos.edit', [
            'articulo' => $articulo,
            'tipos' => TipoArticulo::all(),
            'proveedores' => Proveedor::orderBy('nombre_comercial')->get(),
        ]);
    }

    public function update(Request $request, Articulo $articulo)
    {
        $datos = $request->validate([
            'descripcion' => 'required|max:30',
            'precio_venta' => 'required|integer|min:0',
            'precio_costo' => 'required|integer|min:0',
            'cod_tipo_articulo' => 'required|exists:tipo_articulo,id_tipoarticulo',
            'cod_proveedor' => 'required|exists:proveedor,no_documento',
        ]);

        $articulo->update($datos);

        return redirect()->route('articulos.index')->with('ok', 'Artículo actualizado correctamente.');
    }
        public function destroy(Articulo $articulo)
    {
        $tieneVentas = \App\Models\DetalleFactura::where('cod_articulo', $articulo->id_articulo)->exists();

        if ($tieneVentas) {
            return redirect()->route('articulos.index')
                ->with('error', 'No se puede eliminar: el artículo tiene ventas registradas.');
        }

        $articulo->delete();

        return redirect()->route('articulos.index')->with('ok', 'Artículo eliminado correctamente.');
    }
}
