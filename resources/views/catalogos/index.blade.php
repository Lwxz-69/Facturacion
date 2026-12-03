@extends('layouts.app')
@section('titulo', $c['titulo'])

@section('contenido')
    <h1>{{ $c['titulo'] }}</h1>

    <form method="POST" action="{{ route('catalogos.store', $tipo) }}" style="display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap;margin-bottom:16px">
        @csrf
        <div style="width:120px">
            <label>Código</label>
            <input type="number" name="codigo" min="1" value="{{ old('codigo') }}" required>
        </div>
        <div style="flex:1;min-width:200px">
            <label>Descripción</label>
            <input type="text" name="descripcion" maxlength="{{ $c['max'] }}" value="{{ old('descripcion') }}" required>
        </div>
        <button class="btn" type="submit"><i class="bi bi-plus-circle"></i> Agregar</button>
    </form>

    <table>
        <thead><tr><th style="width:120px">Código</th><th>Descripción</th><th style="width:120px"></th></tr></thead>
        <tbody>
            @forelse($filas as $f)
                <tr>
                    <td>{{ $f->{$c['pk']} }}</td>
                    <td>{{ $f->{$c['campo']} }}</td>
                    <td style="white-space:nowrap">
                        <a class="btn" href="{{ route('catalogos.edit', [$tipo, $f->{$c['pk']}]) }}"><i class="bi bi-pencil-fill"></i></a>
                        <form method="POST" action="{{ route('catalogos.destroy', [$tipo, $f->{$c['pk']}]) }}" style="display:inline" onsubmit="return confirm('¿Eliminar este registro?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-rojo" type="submit"><i class="bi bi-trash-fill"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3">No hay registros.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
