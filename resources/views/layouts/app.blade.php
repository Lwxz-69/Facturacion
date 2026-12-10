<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'FerroMax')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; margin: 0; background: #f3f4f6; color: #1f2937; }
        nav { background: #1f2937; padding: 0 20px; display: flex; gap: 2px; align-items: center; flex-wrap: wrap; }
        nav .marca { color: #fff; font-weight: bold; margin-right: 20px; padding: 14px 0; text-decoration: none; display: flex; align-items: center; gap: 8px; font-size: 20px; }
        nav .marca i { font-size: 26px; color: #f97316; }
        nav a.item { color: #e5e7eb; text-decoration: none; padding: 14px 12px; display: flex; align-items: center; gap: 6px; transition: background .2s; }
        nav a.item:hover { background: #ea580c; color: #fff; }
        nav a.item.activo { background: #ea580c; color: #fff; border-bottom: 3px solid #fdba74; }
        .contenedor { max-width: 1000px; margin: 24px auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,.1); }
        h1 { margin-top: 0; font-size: 22px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { padding: 8px 10px; border-bottom: 1px solid #e5e7eb; text-align: left; font-size: 14px; }
        th { background: #fff7ed; }
        label { display: block; margin: 10px 0 4px; font-weight: bold; font-size: 14px; }
        input, select { width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 4px; }
        .fila { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .btn { display: inline-block; background: #f97316; color: #fff; border: 0; padding: 9px 16px; border-radius: 4px; cursor: pointer; text-decoration: none; font-size: 14px; }
        .btn:hover { background: #ea580c; }
        .btn-gris { background: #6b7280; }
        .btn-gris:hover { background: #4b5563; }
        .btn-rojo { background: #dc2626; }
        .btn-rojo:hover { background: #b91c1c; }
        .ok { background: #dcfce7; color: #166534; padding: 10px; border-radius: 4px; margin-bottom: 12px; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 4px; margin-bottom: 12px; }
        .barra { display: flex; gap: 8px; align-items: center; justify-content: space-between; flex-wrap: wrap; }
        .buscador { display: flex; gap: 8px; margin: 12px 0; }
        .buscador input { flex: 1; width: auto; }
        .salir { margin-left: auto; }
        .salir button { background: none; border: 0; color: #e5e7eb; cursor: pointer; padding: 14px 12px; font-size: 16px; display: flex; align-items: center; gap: 6px; }
        .salir button:hover { color: #fff; }
        .menu-cat { position: relative; }
        .menu-cat .sub { display: none; position: absolute; top: 100%; left: 0; background: #374151; min-width: 190px; z-index: 10; box-shadow: 0 8px 16px rgba(0,0,0,.25); }
        .menu-cat:hover .sub { display: block; }
        .menu-cat .sub a { display: block; color: #e5e7eb; text-decoration: none; padding: 10px 14px; }
        .menu-cat .sub a:hover { background: #ea580c; color: #fff; }
    </style>
</head>
<body>
    <nav>
        <a class="marca" href="{{ route('inicio') }}"><i class="bi bi-tools"></i> FerroMax</a>
        <a class="item {{ request()->routeIs('inicio') ? 'activo' : '' }}" href="{{ route('inicio') }}"><i class="bi bi-house-door-fill"></i> Inicio</a>
        <a class="item {{ request()->routeIs('clientes.*') ? 'activo' : '' }}" href="{{ route('clientes.index') }}"><i class="bi bi-people-fill"></i> Clientes</a>
        <a class="item {{ request()->routeIs('proveedores.*') ? 'activo' : '' }}" href="{{ route('proveedores.index') }}"><i class="bi bi-truck"></i> Proveedores</a>
        <a class="item {{ request()->routeIs('articulos.*') ? 'activo' : '' }}" href="{{ route('articulos.index') }}"><i class="bi bi-box-seam-fill"></i> Artículos</a>
        <a class="item {{ request()->routeIs('facturas.*') ? 'activo' : '' }}" href="{{ route('facturas.index') }}"><i class="bi bi-cash-coin"></i> Facturas</a>
        <a class="item {{ request()->routeIs('devoluciones.*') ? 'activo' : '' }}" href="{{ route('devoluciones.index') }}"><i class="bi bi-arrow-return-left"></i> Devoluciones</a>
        <a class="item {{ request()->routeIs('consultas.*') ? 'activo' : '' }}" href="{{ route('consultas.index') }}"><i class="bi bi-search"></i> Consultas</a>

        <div class="menu-cat">
            <a class="item {{ request()->routeIs('catalogos.*') ? 'activo' : '' }}" href="{{ route('catalogos.index', 'ciudades') }}"><i class="bi bi-gear-fill"></i> Catálogos <i class="bi bi-caret-down-fill" style="font-size:11px"></i></a>
            <div class="sub">
                <a href="{{ route('catalogos.index', 'ciudades') }}">Ciudades</a>
                <a href="{{ route('catalogos.index', 'tipos-documento') }}">Tipos de documento</a>
                <a href="{{ route('catalogos.index', 'tipos-articulo') }}">Tipos de artículo</a>
                <a href="{{ route('catalogos.index', 'formas-pago') }}">Formas de pago</a>
            </div>
        </div>

        <form class="salir" method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }} · <i class="bi bi-box-arrow-right"></i> Salir</button>
        </form>
    </nav>

    <div class="contenedor">
        @if(session('ok'))
            <div class="ok">{{ session('ok') }}</div>
        @endif
        @if(session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="error">
                <ul style="margin:0;padding-left:18px">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('contenido')
    </div>
</body>
</html>
