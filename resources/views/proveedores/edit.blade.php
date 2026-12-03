@extends('layouts.app')
@section('titulo', 'Editar proveedor')

@section('contenido')
    <h1>Editar proveedor</h1>
    <p>Documento: <strong>{{ $proveedor->no_documento }}</strong></p>

    <form method="POST" action="{{ route('proveedores.update', $proveedor->no_documento) }}">
        @csrf
        @method('PUT')
        <div class="fila">
            <div>
                <label>Tipo de documento</label>
                <select name="cod_tipo_documento" required>
                    @foreach($tipos as $t)
                        <option value="{{ $t->id_tipo_documento }}" @selected(old('cod_tipo_documento', $proveedor->cod_tipo_documento) == $t->id_tipo_documento)>{{ $t->descripcion }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Ciudad</label>
                <select name="cod_ciudad" required>
                    @foreach($ciudades as $ci)
                        <option value="{{ $ci->codigo_ciudad }}" @selected(old('cod_ciudad', $proveedor->cod_ciudad) == $ci->codigo_ciudad)>{{ $ci->nombre_ciudad }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Nombre</label>
                <input type="text" name="nombre" value="{{ old('nombre', $proveedor->nombre) }}" maxlength="20" required>
            </div>
            <div>
                <label>Apellido</label>
                <input type="text" name="apellido" value="{{ old('apellido', $proveedor->apellido) }}" maxlength="20" required>
            </div>
            <div>
                <label>Nombre comercial</label>
                <input type="text" name="nombre_comercial" value="{{ old('nombre_comercial', $proveedor->nombre_comercial) }}" maxlength="20" required>
            </div>
            <div>
                <label>Dirección</label>
                <input type="text" name="direccion" value="{{ old('direccion', $proveedor->direccion) }}" maxlength="20">
            </div>
            <div>
                <label>Teléfono</label>
                <input type="text" name="telefono" value="{{ old('telefono', $proveedor->telefono) }}" maxlength="15">
            </div>
        </div>

        <p style="margin-top:20px">
            <button class="btn" type="submit">Guardar cambios</button>
            <a class="btn btn-gris" href="{{ route('proveedores.index') }}">Cancelar</a>
        </p>
    </form>
@endsection
