@extends('layouts.app')
@section('titulo', 'Actualizar stock')

@section('contenido')
    <h1>Actualizar stock</h1>
    <p><strong>{{ $articulo->descripcion }}</strong> (código {{ $articulo->id_articulo }}) — Stock actual: <strong>{{ $articulo->stock }}</strong></p>

    <form method="POST" action="{{ route('articulos.stock.update', $articulo->id_articulo) }}">
        @csrf
        @method('PUT')
        <label>Acción</label>
        <select name="accion" required>
            <option value="sumar">Sumar al stock (ingreso de mercadería)</option>
            <option value="fijar">Fijar stock exacto (corrección de inventario)</option>
        </select>

        <label>Cantidad</label>
        <input type="number" name="cantidad" min="1" required>

        <p style="margin-top:20px">
            <button class="btn" type="submit">Actualizar</button>
            <a class="btn btn-gris" href="{{ route('articulos.index') }}">Cancelar</a>
        </p>
    </form>
@endsection
