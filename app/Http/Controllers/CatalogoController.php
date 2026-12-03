<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CatalogoController extends Controller
{
    // tabla, clave, columna de texto, largo máximo, título, tablas que dependen de ella [tabla => columna]
    private function config(string $tipo): array
    {
        $catalogos = [
            'ciudades' => [
                'tabla' => 'ciudad', 'pk' => 'codigo_ciudad', 'campo' => 'nombre_ciudad',
                'max' => 30, 'titulo' => 'Ciudades',
                'usos' => ['cliente' => 'cod_ciudad', 'proveedor' => 'cod_ciudad'],
            ],
            'tipos-documento' => [
                'tabla' => 'tipo_de_documento', 'pk' => 'id_tipo_documento', 'campo' => 'descripcion',
                'max' => 10, 'titulo' => 'Tipos de documento',
                'usos' => ['cliente' => 'cod_tipo_documento', 'proveedor' => 'cod_tipo_documento'],
            ],
            'tipos-articulo' => [
                'tabla' => 'tipo_articulo', 'pk' => 'id_tipoarticulo', 'campo' => 'descripcion_articulo',
                'max' => 30, 'titulo' => 'Tipos de artículo',
                'usos' => ['articulo' => 'cod_tipo_articulo'],
            ],
            'formas-pago' => [
                'tabla' => 'forma_de_pago', 'pk' => 'id_formapago', 'campo' => 'descripcion_formapago',
                'max' => 20, 'titulo' => 'Formas de pago',
                'usos' => ['factura' => 'cod_formapago'],
            ],
        ];

        abort_unless(isset($catalogos[$tipo]), 404);

        return $catalogos[$tipo];
    }

    public function index(string $tipo)
    {
        $c = $this->config($tipo);
        $filas = DB::table($c['tabla'])->orderBy($c['pk'])->get();

        return view('catalogos.index', compact('tipo', 'c', 'filas'));
    }

    public function store(Request $request, string $tipo)
    {
        $c = $this->config($tipo);

        $request->validate([
            'codigo' => "required|integer|min:1|unique:{$c['tabla']},{$c['pk']}",
            'descripcion' => "required|max:{$c['max']}",
        ]);

        DB::table($c['tabla'])->insert([
            $c['pk'] => $request->codigo,
            $c['campo'] => $request->descripcion,
        ]);

        return redirect()->route('catalogos.index', $tipo)->with('ok', 'Registro creado correctamente.');
    }

    public function edit(string $tipo, int $id)
    {
        $c = $this->config($tipo);
        $fila = DB::table($c['tabla'])->where($c['pk'], $id)->first();
        abort_unless($fila, 404);

        return view('catalogos.edit', compact('tipo', 'c', 'fila', 'id'));
    }

    public function update(Request $request, string $tipo, int $id)
    {
        $c = $this->config($tipo);

        $request->validate(['descripcion' => "required|max:{$c['max']}"]);

        DB::table($c['tabla'])->where($c['pk'], $id)->update([$c['campo'] => $request->descripcion]);

        return redirect()->route('catalogos.index', $tipo)->with('ok', 'Registro actualizado correctamente.');
    }

    public function destroy(string $tipo, int $id)
    {
        $c = $this->config($tipo);

        foreach ($c['usos'] as $tabla => $columna) {
            if (DB::table($tabla)->where($columna, $id)->exists()) {
                return redirect()->route('catalogos.index', $tipo)
                    ->with('error', "No se puede eliminar: está en uso en la tabla {$tabla}.");
            }
        }

        DB::table($c['tabla'])->where($c['pk'], $id)->delete();

        return redirect()->route('catalogos.index', $tipo)->with('ok', 'Registro eliminado correctamente.');
    }
}
