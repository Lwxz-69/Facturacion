@extends('layouts.app')
@section('titulo', 'Editar')

@section('contenido')
    <h1>Editar: {{ $c['titulo'] }}</h1>
    <p>Código: <strong>{{ $id }}</strong></p>

    <form method="POST" action="{{ route('catalogos.update', [$tipo, $id]) }}">
        @csrf
        @method('PUT')
        <label>Descripción</label>
        <input type="text" name="descripcion" maxlength="{{ $c['max'] }}" value="{{ old('descripcion', $fila->{$c['campo']}) }}" required>

        <p style="margin-top:20px">
            <button class="btn" type="submit">Guardar cambios</button>
            <a class="btn btn-gris" href="{{ route('catalogos.index', $tipo) }}">Cancelar</a>
        </p>
    </form>
@endsection
