@extends('layouts.app')
@section('titulo', 'Proveedores')

@section('contenido')
    <div class="barra">
        <h1>Proveedores</h1>
        <a class="btn" href="{{ route('proveedores.create') }}">+ Nuevo proveedor</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Documento</th><th>Tipo</th><th>Nombre</th><th>Apellido</th>
                <th>Nombre comercial</th><th>Dirección</th><th>Ciudad</th><th>Teléfono</th><th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($proveedores as $p)
                <tr>
                    <td>{{ $p->no_documento }}</td>
                    <td>{{ $p->tipoDocumento->descripcion ?? '' }}</td>
                    <td>{{ $p->nombre }}</td>
                    <td>{{ $p->apellido }}</td>
                    <td>{{ $p->nombre_comercial }}</td>
                    <td>{{ $p->direccion }}</td>
                    <td>{{ $p->ciudad->nombre_ciudad ?? '' }}</td>
                    <td>{{ $p->telefono }}</td>
                    <td style="white-space:nowrap">
                        <a class="btn" href="{{ route('proveedores.edit', $p->no_documento) }}"><i class="bi bi-pencil-fill"></i></a>
                        <form method="POST" action="{{ route('proveedores.destroy', $p->no_documento) }}" style="display:inline" onsubmit="return confirm('¿Eliminar este proveedor?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-rojo" type="submit"><i class="bi bi-trash-fill"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9">No hay proveedores registrados.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
