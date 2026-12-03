@extends('layouts.app')
@section('titulo', 'Nueva venta')

@section('contenido')
    <h1>Realizar venta (factura N.º {{ $siguiente }})</h1>

    <form method="POST" action="{{ route('facturas.store') }}">
        @csrf
        <div class="fila">
            <div>
                <label>Cliente</label>
                <select name="cod_cliente" required>
                    <option value="">-- Seleccione --</option>
                    @foreach($clientes as $c)
                        <option value="{{ $c->documento }}" @selected(old('cod_cliente') == $c->documento)>{{ $c->documento }} - {{ $c->nombres }} {{ $c->apellidos }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Forma de pago</label>
                <select name="cod_formapago" required>
                    <option value="">-- Seleccione --</option>
                    @foreach($formas as $f)
                        <option value="{{ $f->id_formapago }}" @selected(old('cod_formapago') == $f->id_formapago)>{{ $f->descripcion_formapago }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Empleado que atiende</label>
                <input type="text" name="nombre_empleado" value="{{ old('nombre_empleado') }}" maxlength="30" required>
            </div>
        </div>

        <h2 style="font-size:16px;margin-top:24px">Artículos</h2>
        <table id="tabla-items">
            <thead>
                <tr><th>Artículo</th><th style="width:110px">Cantidad</th><th style="width:110px">P. unit.</th><th style="width:110px">Importe</th><th style="width:60px"></th></tr>
            </thead>
            <tbody></tbody>
        </table>
        <p><button type="button" class="btn btn-gris" id="agregar">+ Agregar artículo</button></p>

        <table style="width:300px;margin-left:auto">
            <tr><td>Subtotal</td><td id="t-sub" style="text-align:right">0.00</td></tr>
            <tr><td>IGV (18%)</td><td id="t-igv" style="text-align:right">0.00</td></tr>
            <tr><th>Total</th><th id="t-total" style="text-align:right">0.00</th></tr>
        </table>

        <p style="margin-top:20px">
            <button class="btn" type="submit">Generar factura</button>
            <a class="btn btn-gris" href="{{ route('facturas.index') }}">Cancelar</a>
        </p>
    </form>

      <script>
        const articulos = @json($articulos);

        const tbody = document.querySelector('#tabla-items tbody');
        let contador = 0;

        function agregarFila() {
            const i = contador++;
            const tr = document.createElement('tr');
            let opciones = '<option value="">-- Seleccione --</option>';
            articulos.forEach(a => {
                opciones += `<option value="${a.id}">${a.nombre} (stock ${a.stock})</option>`;
            });
            tr.innerHTML = `
                <td><select name="items[${i}][cod_articulo]" required>${opciones}</select></td>
                <td><input type="number" name="items[${i}][cantidad]" min="1" value="1" required></td>
                <td class="precio">0.00</td>
                <td class="importe">0.00</td>
                <td><button type="button" class="btn btn-gris quitar">X</button></td>`;
            tbody.appendChild(tr);
            tr.querySelector('select').addEventListener('change', calcular);
            tr.querySelector('input').addEventListener('input', calcular);
            tr.querySelector('.quitar').addEventListener('click', () => { tr.remove(); calcular(); });
            calcular();
        }

        function calcular() {
            let subtotal = 0;
            tbody.querySelectorAll('tr').forEach(tr => {
                const id = tr.querySelector('select').value;
                const cant = parseInt(tr.querySelector('input').value) || 0;
                const art = articulos.find(a => a.id == id);
                const precio = art ? art.precio : 0;
                const importe = precio * cant;
                tr.querySelector('.precio').textContent = precio.toFixed(2);
                tr.querySelector('.importe').textContent = importe.toFixed(2);
                subtotal += importe;
            });
            const igv = Math.round(subtotal * 0.18);
            document.getElementById('t-sub').textContent = subtotal.toFixed(2);
            document.getElementById('t-igv').textContent = igv.toFixed(2);
            document.getElementById('t-total').textContent = (subtotal + igv).toFixed(2);
        }

        document.getElementById('agregar').addEventListener('click', agregarFila);
        agregarFila();
    </script>
@endsection
