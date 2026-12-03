@extends('layouts.app')
@section('titulo', 'Nuevo proveedor')

@section('contenido')
    <h1>Registrar proveedor</h1>

    <form method="POST" action="{{ route('proveedores.store') }}">
        @csrf
        <div class="fila">
            <div>
                <label>Tipo de documento</label>
                <select name="cod_tipo_documento" required>
                    <option value="">-- Seleccione --</option>
                    @foreach($tipos as $t)
                        <option value="{{ $t->id_tipo_documento }}" @selected(old('cod_tipo_documento') == $t->id_tipo_documento)>{{ $t->descripcion }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>N.º de documento</label>
                <input type="text" name="no_documento" value="{{ old('no_documento') }}" maxlength="20" required>
            </div>
            <div>
                <label>Nombre</label>
                <input type="text" name="nombre" value="{{ old('nombre') }}" maxlength="20" required>
            </div>
            <div>
                <label>Apellido</label>
                <input type="text" name="apellido" value="{{ old('apellido') }}" maxlength="20" required>
            </div>
            <div>
                <label>Nombre comercial</label>
                <input type="text" name="nombre_comercial" value="{{ old('nombre_comercial') }}" maxlength="20" required>
            </div>
            <div>
                <label>Dirección</label>
                <input type="text" name="direccion" value="{{ old('direccion') }}" maxlength="20">
            </div>
            <div>
                <label>Ciudad</label>
                <select name="cod_ciudad" required>
                    <option value="">-- Seleccione --</option>
                    @foreach($ciudades as $ci)
                        <option value="{{ $ci->codigo_ciudad }}" @selected(old('cod_ciudad') == $ci->codigo_ciudad)>{{ $ci->nombre_ciudad }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Teléfono</label>
                <input type="text" name="telefono" value="{{ old('telefono') }}" maxlength="15">
            </div>
        </div>

        <p style="margin-top:20px">
            <button class="btn" type="submit">Guardar</button>
            <a class="btn btn-gris" href="{{ route('proveedores.index') }}">Cancelar</a>
        </p>
    </form>
@endsection
