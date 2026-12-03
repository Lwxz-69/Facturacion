@extends('layouts.app')
@section('titulo', 'Devoluciones')

@section('contenido')
    <div class="barra">
        <h1>Devoluciones</h1>
        <a class="btn" href="{{ route('devoluciones.create') }}">+ Nueva devolución</a>
    </div>

    <table>
        <thead>
            <tr><th>Factura</th><th>Artículo</th><th>Cantidad</th><th>Motivo</th><th>Fecha</th></tr>
        </thead>
        <tbody>
            @forelse($devoluciones as $d)
                <tr>
                    <td>{{ $d->cod_detallefactura }}</td>
                    <td>{{ $d->articulo->descripcion ?? $d->cod_detallearticulo }}</td>
                    <td>{{ $d->cantidad }}</td>
                    <td>{{ $d->motivo }}</td>
                    <td>{{ $d->fecha_devolucion }}</td>
                </tr>
            @empty
                <tr><td colspan="5">No hay devoluciones registradas.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
