@extends('layouts.app')
@section('titulo', 'Facturas')

@section('contenido')
    <div class="barra">
        <h1>Facturas</h1>
        <a class="btn" href="{{ route('facturas.create') }}">+ Nueva venta</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>N.º</th><th>Fecha</th><th>Cliente</th><th>Empleado</th>
                <th>Pago</th><th>IGV</th><th>Total</th><th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($facturas as $f)
                <tr>
                    <td>{{ $f->num_factura }}</td>
                    <td>{{ $f->fecha_facturacion }}</td>
                    <td>{{ $f->cliente->nombres ?? '' }} {{ $f->cliente->apellidos ?? '' }}</td>
                    <td>{{ $f->nombre_empleado }}</td>
                    <td>{{ $f->formaPago->descripcion_formapago ?? '' }}</td>
                    <td>{{ number_format($f->iva, 2) }}</td>
                    <td>{{ number_format($f->total_factura, 2) }}</td>
                    <td><a class="btn" href="{{ route('facturas.show', $f->num_factura) }}">Ver</a></td>
                </tr>
            @empty
                <tr><td colspan="8">No hay facturas registradas.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
