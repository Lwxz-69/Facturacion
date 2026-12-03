@extends('layouts.app')
@section('titulo', 'Inicio')

@section('contenido')
    <style>
        .bienvenida { display: flex; align-items: center; gap: 16px; margin-bottom: 24px; }
        .bienvenida .logo { font-size: 54px; color: #1e3a8a; }
        .bienvenida h1 { margin: 0; font-size: 26px; }
        .bienvenida p { margin: 4px 0 0; color: #6b7280; }
        .tarjetas { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 28px; }
        .tarjeta { color: #fff; border-radius: 10px; padding: 18px; display: flex; justify-content: space-between; align-items: center; transition: transform .2s, box-shadow .2s; text-decoration: none; }
        .tarjeta:hover { transform: translateY(-4px); box-shadow: 0 10px 20px rgba(0,0,0,.2); }
        .tarjeta .num { font-size: 30px; font-weight: bold; }
        .tarjeta .txt { font-size: 14px; opacity: .9; }
        .tarjeta i { font-size: 40px; opacity: .6; }
        .c1 { background: #2563eb; } .c2 { background: #059669; } .c3 { background: #d97706; }
        .c4 { background: #7c3aed; } .c5 { background: #0891b2; } .c6 { background: #dc2626; }
        .accesos { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 24px; }
    </style>

    <div class="bienvenida">
        <i class="bi bi-receipt-cutoff logo"></i>
        <div>
            <h1>Sistema de Facturación y Control de Inventarios</h1>
            <p>Bienvenido, {{ auth()->user()->name }}. Resumen del día {{ now()->format('d/m/Y') }}.</p>
        </div>
    </div>

    <div class="tarjetas">
        <a class="tarjeta c1" href="{{ route('clientes.index') }}"><div><div class="num">{{ $clientes }}</div><div class="txt">Clientes</div></div><i class="bi bi-people-fill"></i></a>
        <a class="tarjeta c2" href="{{ route('proveedores.index') }}"><div><div class="num">{{ $proveedores }}</div><div class="txt">Proveedores</div></div><i class="bi bi-truck"></i></a>
        <a class="tarjeta c3" href="{{ route('articulos.index') }}"><div><div class="num">{{ $articulos }}</div><div class="txt">Artículos</div></div><i class="bi bi-box-seam-fill"></i></a>
        <a class="tarjeta c4" href="{{ route('facturas.index') }}"><div><div class="num">{{ number_format($ventasHoy, 2) }}</div><div class="txt">Ventas de hoy ({{ $facturasHoy }})</div></div><i class="bi bi-cash-coin"></i></a>
        <a class="tarjeta c6" href="{{ route('consultas.index', ['limite' => 5]) }}"><div><div class="num">{{ $stockBajo }}</div><div class="txt">Stock bajo (≤ 5)</div></div><i class="bi bi-exclamation-triangle-fill"></i></a>
    </div>

    <div class="accesos">
        <a class="btn" href="{{ route('facturas.create') }}"><i class="bi bi-plus-circle"></i> Nueva venta</a>
        <a class="btn btn-gris" href="{{ route('articulos.create') }}"><i class="bi bi-box-seam"></i> Nuevo artículo</a>
        <a class="btn btn-gris" href="{{ route('clientes.create') }}"><i class="bi bi-person-plus"></i> Nuevo cliente</a>
    </div>

    <h2 style="font-size:17px"><i class="bi bi-clock-history"></i> Últimas facturas</h2>
    <table>
        <thead><tr><th>N.º</th><th>Fecha</th><th>Cliente</th><th style="text-align:right">Total</th></tr></thead>
        <tbody>
            @forelse($ultimas as $f)
                <tr>
                    <td><a href="{{ route('facturas.show', $f->num_factura) }}">{{ $f->num_factura }}</a></td>
                    <td>{{ $f->fecha_facturacion }}</td>
                    <td>{{ $f->cliente->nombres ?? '' }} {{ $f->cliente->apellidos ?? '' }}</td>
                    <td style="text-align:right">{{ number_format($f->total_factura, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="4">Aún no hay facturas.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
