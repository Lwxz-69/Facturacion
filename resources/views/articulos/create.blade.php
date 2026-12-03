@extends('layouts.app')
@section('titulo', 'Nuevo artículo')

@section('contenido')
    <h1>Registrar artículo</h1>

    @if($proveedores->isEmpty())
        <div class="error">Primero debes registrar al menos un proveedor.</div>
    @endif

    <form method="POST" action="{{ route('articulos.store') }}">
        @csrf
        <div class="fila">
            <div>
                <label>Código del artículo</label>
                <input type="number" name="id_articulo" value="{{ old('id_articulo') }}" min="1" required>
            </div>
            <div>
                <label>Descripción</label>
                <input type="text" name="descripcion" value="{{ old('descripcion') }}" maxlength="30" required>
            </div>
            <div>
                <label>Tipo de artículo</label>
                <select name="cod_tipo_articulo" required>
                    <option value="">-- Seleccione --</option>
                    @foreach($tipos as $t)
                        <option value="{{ $t->id_tipoarticulo }}" @selected(old('cod_tipo_articulo') == $t->id_tipoarticulo)>{{ $t->descripcion_articulo }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Proveedor</label>
                <select name="cod_proveedor" required>
                    <option value="">-- Seleccione --</option>
                    @foreach($proveedores as $p)
                        <option value="{{ $p->no_documento }}" @selected(old('cod_proveedor') == $p->no_documento)>{{ $p->nombre_comercial }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Precio de venta</label>
                <input type="number" name="precio_venta" value="{{ old('precio_venta') }}" min="0" required>
            </div>
            <div>
                <label>Precio de costo</label>
                <input type="number" name="precio_costo" value="{{ old('precio_costo') }}" min="0" required>
            </div>
            <div>
                <label>Stock inicial</label>
                <input type="number" name="stock" value="{{ old('stock', 0) }}" min="0" required>
            </div>
        </div>

        <p style="margin-top:20px">
            <button class="btn" type="submit">Guardar</button>
            <a class="btn btn-gris" href="{{ route('articulos.index') }}">Cancelar</a>
        </p>
    </form>
@endsection
