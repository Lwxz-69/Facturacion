<?php

namespace App\Http\Controllers;

use App\Models\Ciudad;
use App\Models\Proveedor;
use App\Models\TipoDocumento;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    public function index()
    {
        $proveedores = Proveedor::with(['tipoDocumento', 'ciudad'])
            ->orderBy('nombre_comercial')
            ->get();

        return view('proveedores.index', compact('proveedores'));
    }

    public function create()
    {
        return view('proveedores.create', [
            'tipos' => TipoDocumento::all(),
            'ciudades' => Ciudad::all(),
        ]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'no_documento' => 'required|max:20|unique:proveedor,no_documento',
            'cod_tipo_documento' => 'required|exists:tipo_de_documento,id_tipo_documento',
            'nombre' => 'required|max:20',
            'apellido' => 'required|max:20',
            'nombre_comercial' => 'required|max:20',
            'direccion' => 'nullable|max:20',
            'cod_ciudad' => 'required|exists:ciudad,codigo_ciudad',
            'telefono' => 'nullable|max:15',
        ]);

        Proveedor::create($datos);

        return redirect()->route('proveedores.index')->with('ok', 'Proveedor registrado correctamente.');
    }
        public function edit(Proveedor $proveedor)
    {
        return view('proveedores.edit', [
            'proveedor' => $proveedor,
            'tipos' => TipoDocumento::all(),
            'ciudades' => Ciudad::all(),
        ]);
    }

    public function update(Request $request, Proveedor $proveedor)
    {
        $datos = $request->validate([
            'cod_tipo_documento' => 'required|exists:tipo_de_documento,id_tipo_documento',
            'nombre' => 'required|max:20',
            'apellido' => 'required|max:20',
            'nombre_comercial' => 'required|max:20',
            'direccion' => 'nullable|max:20',
            'cod_ciudad' => 'required|exists:ciudad,codigo_ciudad',
            'telefono' => 'nullable|max:15',
        ]);

        $proveedor->update($datos);

        return redirect()->route('proveedores.index')->with('ok', 'Proveedor actualizado correctamente.');
    }

    public function destroy(Proveedor $proveedor)
    {
        if ($proveedor->articulos()->exists()) {
            return redirect()->route('proveedores.index')
                ->with('error', 'No se puede eliminar: el proveedor tiene artículos asociados.');
        }

        $proveedor->delete();

        return redirect()->route('proveedores.index')->with('ok', 'Proveedor eliminado correctamente.');
    }
}
