@extends('layouts.app')
@section('titulo', 'Editar cliente')

@section('contenido')
    <h1>Editar cliente</h1>
    <p>Documento: <strong>{{ $cliente->documento }}</strong></p>

    <form method="POST" action="{{ route('clientes.update', $cliente->documento) }}">
        @csrf
        @method('PUT')
        <div class="fila">
            <div>
                <label>Tipo de documento</label>
                <select name="cod_tipo_documento" required>
                    @foreach($tipos as $t)
                        <option value="{{ $t->id_tipo_documento }}" @selected(old('cod_tipo_documento', $cliente->cod_tipo_documento) == $t->id_tipo_documento)>{{ $t->descripcion }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Ciudad</label>
                <select name="cod_ciudad" required>
                    @foreach($ciudades as $ci)
                        <option value="{{ $ci->codigo_ciudad }}" @selected(old('cod_ciudad', $cliente->cod_ciudad) == $ci->codigo_ciudad)>{{ $ci->nombre_ciudad }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Nombres</label>
                <input type="text" name="nombres" value="{{ old('nombres', $cliente->nombres) }}" maxlength="30" required>
            </div>
            <div>
                <label>Apellidos</label>
                <input type="text" name="apellidos" value="{{ old('apellidos', $cliente->apellidos) }}" maxlength="30" required>
            </div>
            <div>
                <label>Dirección</label>
                <input type="text" name="direccion" value="{{ old('direccion', $cliente->direccion) }}" maxlength="20">
            </div>
            <div>
                <label>Teléfono</label>
                <input type="text" name="telefono" value="{{ old('telefono', $cliente->telefono) }}" maxlength="20">
            </div>
        </div>

        <p style="margin-top:20px">
            <button class="btn" type="submit">Guardar cambios</button>
            <a class="btn btn-gris" href="{{ route('clientes.index') }}">Cancelar</a>
        </p>
    </form>
@endsection
