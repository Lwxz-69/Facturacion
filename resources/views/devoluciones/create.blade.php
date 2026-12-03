@extends('layouts.app')
@section('titulo', 'Nueva devolución')

@section('contenido')
    <h1>Registrar devolución</h1>

    <form method="POST" action="{{ route('devoluciones.store') }}">
        @csrf
        <div class="fila">
            <div>
                <label>Factura</label>
                <select name="cod_factura" id="factura" required>
                    <option value="">-- Seleccione --</option>
                    @foreach($facturas as $f)
                        <option value="{{ $f->num_factura }}">
                            {{ $f->num_factura }} - {{ $f->cliente->nombres ?? '' }} {{ $f->cliente->apellidos ?? '' }} ({{ $f->fecha_facturacion }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Artículo</label>
                <select name="cod_articulo" id="articulo" required>
                    <option value="">-- Primero elige la factura --</option>
                </select>
            </div>
            <div>
                <label>Cantidad a devolver</label>
                <input type="number" name="cantidad" min="1" required>
            </div>
            <div>
                <label>Motivo</label>
                <input type="text" name="motivo" maxlength="15" placeholder="Ej: Defectuoso" required>
            </div>
        </div>

        <p style="margin-top:20px">
            <button class="btn" type="submit">Registrar devolución</button>
            <a class="btn btn-gris" href="{{ route('devoluciones.index') }}">Cancelar</a>
        </p>
    </form>

    <script>
        const urlBase = "{{ url('/devoluciones/factura') }}";
        const selFactura = document.getElementById('factura');
        const selArticulo = document.getElementById('articulo');

        selFactura.addEventListener('change', async () => {
            selArticulo.innerHTML = '<option value="">-- Seleccione --</option>';
            if (!selFactura.value) return;

            const resp = await fetch(urlBase + '/' + selFactura.value);
            const detalles = await resp.json();

            detalles.forEach(d => {
                const op = document.createElement('option');
                op.value = d.id;
                op.textContent = d.nombre + ' (comprado: ' + d.cantidad + ')' + (d.devuelto ? ' - ya devuelto' : '');
                op.disabled = d.devuelto;
                selArticulo.appendChild(op);
            });
        });
    </script>
@endsection
