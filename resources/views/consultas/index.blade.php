@extends('layouts.app')
@section('titulo', 'Consultas')

@section('contenido')
    <h1>Consultas</h1>

    <h2 style="font-size:17px">Ventas por cliente y fechas</h2>
    <form method="GET" action="{{ route('consultas.index') }}">
        <div class="fila">
            <div>
                <label>Cliente</label>
                <select name="cliente">
                    <option value="">-- Todos --</option>
                    @foreach($clientes as $c)
                        <option value="{{ $c->documento }}" @selected($cliente == $c->documento)>{{ $c->documento }} - {{ $c->nombres }} {{ $c->apellidos }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Artículos con stock menor o igual a</label>
                <input type="number" name="limite" min="0" value="{{ $limite }}">
            </div>
            <div>
                <label>Desde</label>
                <input type="date" name="desde" value="{{ $desde }}">
            </div>
            <div>
                <label>Hasta</label>
                <input type="date" name="hasta" value="{{ $hasta }}">
            </div>
        </div>
        <p>
            <button class="btn" type="submit">Consultar</button>
            <a class="btn btn-gris" href="{{ route('consultas.index') }}">Limpiar</a>
        </p>
    </form>

    <table>
        <thead>
            <tr><th>N.º</th><th>Fecha</th><th>Cliente</th><th>Pago</th><th style="text-align:right">IGV</th><th style="text-align:right">Total</th><th></th></tr>
        </thead>
        <tbody>
            @forelse($ventas as $f)
                <tr>
                    <td>{{ $f->num_factura }}</td>
                    <td>{{ $f->fecha_facturacion }}</td>
                    <td>{{ $f->cliente->nombres ?? '' }} {{ $f->cliente->apellidos ?? '' }}</td>
                    <td>{{ $f->formaPago->descripcion_formapago ?? '' }}</td>
                    <td style="text-align:right">{{ number_format($f->iva, 2) }}</td>
                    <td style="text-align:right">{{ number_format($f->total_factura, 2) }}</td>
                    <td><a class="btn" href="{{ route('facturas.show', $f->num_factura) }}">Ver</a></td>
                </tr>
            @empty
                <tr><td colspan="7">No hay ventas con esos filtros.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4">Totales ({{ $ventas->count() }} facturas)</th>
                <th style="text-align:right">{{ number_format($totalIgv, 2) }}</th>
                <th style="text-align:right">{{ number_format($totalVentas, 2) }}</th>
                <th></th>
            </tr>
        </tfoot>
    </table>

    <h2 style="font-size:17px;margin-top:32px">Artículos con stock bajo (≤ {{ $limite }})</h2>
    <table>
        <thead>
            <tr><th>Código</th><th>Descripción</th><th>Proveedor</th><th>Stock</th></tr>
        </thead>
        <tbody>
            @forelse($stockBajo as $a)
                <tr>
                    <td>{{ $a->id_articulo }}</td>
                    <td>{{ $a->descripcion }}</td>
                    <td>{{ $a->proveedor->nombre_comercial ?? '' }}</td>
                    <td>{{ $a->stock }}</td>
                </tr>
            @empty
                <tr><td colspan="4">Ningún artículo con stock bajo.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
