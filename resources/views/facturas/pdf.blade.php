<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1f2937; }
        h1 { font-size: 20px; margin: 0; color: #1e3a8a; }
        .cab { border-bottom: 3px solid #1e3a8a; padding-bottom: 8px; margin-bottom: 14px; }
        .num { float: right; text-align: right; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th { background: #eff6ff; text-align: left; padding: 6px; border-bottom: 1px solid #9ca3af; }
        td { padding: 6px; border-bottom: 1px solid #e5e7eb; }
        .der { text-align: right; }
        .tot { width: 40%; margin-left: 60%; }
        .tot td, .tot th { padding: 5px; }
        .pie { margin-top: 30px; text-align: center; color: #6b7280; font-size: 10px; }
    </style>
</head>
<body>
    <div class="cab">
        <div class="num"><strong>FACTURA N.º {{ $factura->num_factura }}</strong><br>Fecha: {{ $factura->fecha_facturacion }}</div>
        <h1>Facturación e Inventario</h1>
        <div>Sistema de Facturación y Control de Inventarios</div>
    </div>

    <p>
        <strong>Cliente:</strong> {{ $factura->cliente->nombres ?? '' }} {{ $factura->cliente->apellidos ?? '' }}<br>
        <strong>Documento:</strong> {{ $factura->cod_cliente }}<br>
        <strong>Forma de pago:</strong> {{ $factura->formaPago->descripcion_formapago ?? '' }}<br>
        <strong>Atendido por:</strong> {{ $factura->nombre_empleado }}
    </p>

    <table>
        <thead>
            <tr><th>Código</th><th>Descripción</th><th class="der">Cant.</th><th class="der">P. unit.</th><th class="der">Importe</th></tr>
        </thead>
        <tbody>
            @foreach($factura->detalles as $d)
                <tr>
                    <td>{{ $d->cod_articulo }}</td>
                    <td>{{ $d->articulo->descripcion ?? '' }}</td>
                    <td class="der">{{ $d->cantidad }}</td>
                    <td class="der">{{ number_format($d->articulo->precio_venta ?? 0, 2) }}</td>
                    <td class="der">{{ number_format($d->total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="tot">
        <tr><td>Subtotal</td><td class="der">{{ number_format($subtotal, 2) }}</td></tr>
        <tr><td>IGV (18%)</td><td class="der">{{ number_format($factura->iva, 2) }}</td></tr>
        <tr><th>Total</th><th class="der">{{ number_format($factura->total_factura, 2) }}</th></tr>
    </table>

    <div class="pie">Gracias por su compra</div>
</body>
</html>
