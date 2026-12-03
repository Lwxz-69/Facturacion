<?php

namespace App\Http\Controllers;

use App\Models\Ciudad;
use App\Models\Cliente;
use App\Models\TipoDocumento;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $clientes = Cliente::with(['tipoDocumento', 'ciudad'])
            ->when($buscar, function ($q) use ($buscar) {
                $q->where('documento', 'like', "%$buscar%")
                  ->orWhere('nombres', 'like', "%$buscar%")
                  ->orWhere('apellidos', 'like', "%$buscar%");
            })
            ->orderBy('apellidos')
            ->get();

        return view('clientes.index', compact('clientes', 'buscar'));
    }

    public function create()
    {
        return view('clientes.create', [
            'tipos' => TipoDocumento::all(),
            'ciudades' => Ciudad::all(),
        ]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'documento' => 'required|max:15|unique:cliente,documento',
            'cod_tipo_documento' => 'required|exists:tipo_de_documento,id_tipo_documento',
            'nombres' => 'required|max:30',
            'apellidos' => 'required|max:30',
            'direccion' => 'nullable|max:20',
            'cod_ciudad' => 'required|exists:ciudad,codigo_ciudad',
            'telefono' => 'nullable|max:20',
        ]);

        Cliente::create($datos);

        return redirect()->route('clientes.index')->with('ok', 'Cliente registrado correctamente.');
    }
        public function edit(Cliente $cliente)
    {
        return view('clientes.edit', [
            'cliente' => $cliente,
            'tipos' => TipoDocumento::all(),
            'ciudades' => Ciudad::all(),
        ]);
    }

    public function update(Request $request, Cliente $cliente)
    {
        $datos = $request->validate([
            'cod_tipo_documento' => 'required|exists:tipo_de_documento,id_tipo_documento',
            'nombres' => 'required|max:30',
            'apellidos' => 'required|max:30',
            'direccion' => 'nullable|max:20',
            'cod_ciudad' => 'required|exists:ciudad,codigo_ciudad',
            'telefono' => 'nullable|max:20',
        ]);

        $cliente->update($datos);

        return redirect()->route('clientes.index')->with('ok', 'Cliente actualizado correctamente.');
    }

    public function destroy(Cliente $cliente)
    {
        if ($cliente->facturas()->exists()) {
            return redirect()->route('clientes.index')
                ->with('error', 'No se puede eliminar: el cliente tiene facturas asociadas.');
        }

        $cliente->delete();

        return redirect()->route('clientes.index')->with('ok', 'Cliente eliminado correctamente.');
    }
}
