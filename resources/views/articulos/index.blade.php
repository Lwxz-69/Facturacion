@extends('layouts.app')
@section('titulo', 'Artículos')

@section('contenido')
    <div class="barra">
        <h1>Artículos</h1>
        <a class="btn" href="{{ route('articulos.create') }}">+ Nuevo artículo</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Código</th><th>Descripción</th><th>Tipo</th><th>Proveedor</th>
                <th>P. venta</th><th>P. costo</th><th>Stock</th><th>Ingreso</th><th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($articulos as $a)
                <tr>
                    <td>{{ $a->id_articulo }}</td>
                    <td>{{ $a->descripcion }}</td>
                    <td>{{ $a->tipoArticulo->descripcion_articulo ?? '' }}</td>
                    <td>{{ $a->proveedor->nombre_comercial ?? '' }}</td>
                    <td>{{ $a->precio_venta }}</td>
                    <td>{{ $a->precio_costo }}</td>
                    <td>{{ $a->stock }}</td>
                    <td>{{ $a->fecha_ingreso }}</td>
                    <td style="white-space:nowrap">
    <a class="btn" href="{{ route('articulos.edit', $a->id_articulo) }}" title="Editar"><i class="bi bi-pencil-fill"></i></a>
    <a class="btn btn-gris" href="{{ route('articulos.stock', $a->id_articulo) }}" title="Stock"><i class="bi bi-boxes"></i> Stock</a>
    <form method="POST" action="{{ route('articulos.destroy', $a->id_articulo) }}" style="display:inline" onsubmit="return confirm('¿Eliminar este artículo?')">
        @csrf
        @method('DELETE')
        <button class="btn btn-rojo" type="submit" title="Eliminar"><i class="bi bi-trash-fill"></i></button>
    </form>
</td>
                </tr>
            @empty
                <tr><td colspan="9">No hay artículos registrados.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
