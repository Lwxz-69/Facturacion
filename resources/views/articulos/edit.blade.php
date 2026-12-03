@extends('layouts.app')
@section('titulo', 'Editar artículo')

@section('contenido')
    <h1>Editar artículo</h1>
    <p>Código: <strong>{{ $articulo->id_articulo }}</strong> — Stock actual: <strong>{{ $articulo->stock }}</strong> (se modifica con el botón "Stock")</p>

    <form method="POST" action="{{ route('articulos.update', $articulo->id_articulo) }}">
        @csrf
        @method('PUT')
        <div class="fila">
            <div>
                <label>Descripción</label>
                <input type="text" name="descripcion" value="{{ old('descripcion', $articulo->descripcion) }}" maxlength="30" required>
            </div>
            <div>
                <label>Tipo de artículo</label>
                <select name="cod_tipo_articulo" required>
                    @foreach($tipos as $t)
                        <option value="{{ $t->id_tipoarticulo }}" @selected(old('cod_tipo_articulo', $articulo->cod_tipo_articulo) == $t->id_tipoarticulo)>{{ $t->descripcion_articulo }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Proveedor</label>
                <select name="cod_proveedor" required>
                    @foreach($proveedores as $p)
                        <option value="{{ $p->no_documento }}" @selected(old('cod_proveedor', $articulo->cod_proveedor) == $p->no_documento)>{{ $p->nombre_comercial }}</option>
                    @endforeach
                </select>
            </div>
            <div></div>
            <div>
                <label>Precio de venta</label>
                <input type="number" name="precio_venta" value="{{ old('precio_venta', $articulo->precio_venta) }}" min="0" required>
            </div>
            <div>
                <label>Precio de costo</label>
                <input type="number" name="precio_costo" value="{{ old('precio_costo', $articulo->precio_costo) }}" min="0" required>
            </div>
        </div>

        <p style="margin-top:20px">
            <button class="btn" type="submit">Guardar cambios</button>
            <a class="btn btn-gris" href="{{ route('articulos.index') }}">Cancelar</a>
        </p>
    </form>
@endsection
