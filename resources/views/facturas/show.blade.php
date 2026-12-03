@extends('layouts.app')
@section('titulo', 'Factura ' . $factura->num_factura)

@section('contenido')
    <div class="barra">
        <h1>Factura N.º {{ $factura->num_factura }}</h1>
        <div>
            <button class="btn" onclick="window.print()">Imprimir</button>
            <a class="btn btn-rojo" href="{{ route('facturas.pdf', $factura->num_factura) }}"><i class="bi bi-file-earmark-pdf-fill"></i> Descargar PDF</a>
            <a class="btn btn-gris" href="{{ route('facturas.index') }}">Volver</a>
        </div>
    </div>

    <p>
        <strong>Fecha:</strong> {{ $factura->fecha_facturacion }}<br>
        <strong>Cliente:</strong> {{ $factura->cliente->nombres ?? '' }} {{ $factura->cliente->apellidos ?? '' }} ({{ $factura->cod_cliente }})<br>
        <strong>Forma de pago:</strong> {{ $factura->formaPago->descripcion_formapago ?? '' }}<br>
        <strong>Atendido por:</strong> {{ $factura->nombre_empleado }}
    </p>

    <table>
        <thead>
            <tr><th>Código</th><th>Descripción</th><th>Cantidad</th><th>P. unit.</th><th style="text-align:right">Importe</th></tr>
        </thead>
        <tbody>
            @foreach($factura->detalles as $d)
                <tr>
                    <td>{{ $d->cod_articulo }}</td>
                    <td>{{ $d->articulo->descripcion ?? '' }}</td>
                    <td>{{ $d->cantidad }}</td>
                    <td>{{ number_format($d->articulo->precio_venta ?? 0, 2) }}</td>
                    <td style="text-align:right">{{ number_format($d->total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table style="width:300px;margin-left:auto">
        <tr><td>Subtotal</td><td style="text-align:right">{{ number_format($subtotal, 2) }}</td></tr>
        <tr><td>IGV (18%)</td><td style="text-align:right">{{ number_format($factura->iva, 2) }}</td></tr>
        <tr><th>Total</th><th style="text-align:right">{{ number_format($factura->total_factura, 2) }}</th></tr>
    </table>
@endsection
