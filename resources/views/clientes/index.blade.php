@extends('layouts.app')
@section('titulo', 'Clientes')

@section('contenido')
    <div class="barra">
        <h1>Clientes</h1>
        <a class="btn" href="{{ route('clientes.create') }}">+ Nuevo cliente</a>
    </div>

    <form method="GET" action="{{ route('clientes.index') }}" class="buscador">
        <input type="text" name="buscar" value="{{ $buscar }}" placeholder="Buscar por documento, nombre o apellido">
        <button class="btn" type="submit">Buscar</button>
        @if($buscar)
            <a class="btn btn-gris" href="{{ route('clientes.index') }}">Limpiar</a>
        @endif
    </form>

    <table>
        <thead>
            <tr>
                <th>Documento</th><th>Tipo</th><th>Nombres</th><th>Apellidos</th>
                <th>Dirección</th><th>Ciudad</th><th>Teléfono</th><th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($clientes as $c)
                <tr>
                    <td>{{ $c->documento }}</td>
                    <td>{{ $c->tipoDocumento->descripcion ?? '' }}</td>
                    <td>{{ $c->nombres }}</td>
                    <td>{{ $c->apellidos }}</td>
                    <td>{{ $c->direccion }}</td>
                    <td>{{ $c->ciudad->nombre_ciudad ?? '' }}</td>
                    <td>{{ $c->telefono }}</td>
                    <td style="white-space:nowrap">
                        <a class="btn" href="{{ route('clientes.edit', $c->documento) }}"><i class="bi bi-pencil-fill"></i></a>
                        <form method="POST" action="{{ route('clientes.destroy', $c->documento) }}" style="display:inline" onsubmit="return confirm('¿Eliminar este cliente?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-rojo" type="submit"><i class="bi bi-trash-fill"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8">No hay clientes registrados.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
