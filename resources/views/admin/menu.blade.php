<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestión de ONG')</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 20px; background: #eeeeee; font-family: Georgia, serif; color: #111; }
        .pagina { max-width: 1100px; margin: auto; background: white; min-height: 650px; }
        .encabezado { display: flex; height: 48px; background: #db321c; }
        .logo { width: 40%; background: #1c376d; color: white; padding: 12px; font-size: 16px; font-weight: bold; }
        .espacio { flex: 1; }
        .cerrar { background: #ffb51b; padding: 8px; margin: 0; }
        .cerrar button { background: transparent; border: 2px solid white; border-radius: 20px; color: white; padding: 5px 15px; cursor: pointer; }
        .contenido { padding: 15px 35px; }
        h1 { font-size: 32px; margin: 0; }
        .subtitulo { font-size: 13px; margin-top: 2px; margin-bottom: 12px; }
    .menu {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    margin-top: 15px;
    margin-bottom: 35px;
}
.menu a.activo {
    background: #213769;
    color: white;
    border-color: #213769;
}
.menu a {
    text-decoration: none;
    color: #0d6efd;
    border: 1px solid #0d6efd;
    border-radius: 6px;
    padding: 6px 16px;
    font-size: 16px;
    background: white;
    text-align: center;
    transition: 0.2s;
    font-family: Arial, sans-serif;
    line-height: 1.5;
}
        .formulario { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 4px #aaa; }
        h2 { font-size: 22px; margin-top: 0; margin-bottom: 18px; }
        .fila { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .fila.cuatro { grid-template-columns: repeat(4, 1fr); }
        .campo { display: flex; flex-direction: column; margin-bottom: 18px; }
        label { font-size: 14px; margin-bottom: 5px; }
        input, select, textarea { padding: 9px; border: 1px solid #ccc; border-radius: 5px; font-family: Georgia, serif; font-size: 14px; background: white; color: #111; width: 100%; }
        textarea { height: 110px; resize: vertical; }
        input.sin-flechas::-webkit-outer-spin-button,
        input.sin-flechas::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
        input.sin-flechas { -moz-appearance: textfield; appearance: textfield; }
        .participantes { border: 1px solid #ddd; border-radius: 8px; padding: 10px; display: flex; gap: 20px; flex-wrap: wrap; }
        .participantes label { display: flex; align-items: center; gap: 5px; margin: 0; }
        .participantes input { width: auto; }
        .btn-registrar { background: #1c376d; color: white; border: none; border-radius: 5px; padding: 10px 25px; margin-top: 15px; cursor: pointer; font-family: Georgia, serif; font-size: 14px; text-decoration: none; display: inline-block; }
        .btn-registrar:hover { background: #294d8c; }
        .acciones { text-align: right; }
        .mensaje { padding: 10px; margin-bottom: 15px; border-radius: 5px; }
        .mensaje p { margin: 3px 0; }
        .exito { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
        .titulo { background: #233d73; color: white; padding: 9px; border-radius: 5px 5px 0 0; font-size: 16px; font-weight: bold; }
        .historial { background: #eeeeee; border: 1px solid #ccc; min-height: 90px; padding: 10px; border-radius: 0 0 4px 4px; font-size: 13px; }
        .registro { background: white; padding: 12px; margin-bottom: 8px; border-radius: 4px; display: flex; justify-content: space-between; align-items: center; gap: 10px; }
        .registro p { margin: 3px 0; }
        .eliminar { background: #c62828; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; }
        @media (max-width: 650px) {
            body { padding: 5px; }
            .contenido { padding: 20px 15px; }
            .fila, .fila.cuatro { grid-template-columns: 1fr; gap: 0; }
            .menu { gap: 7px; }
            .menu a { flex: 1 1 40%; padding: 8px; }
            .logo { width: 55%; font-size: 13px; }
            h1 { font-size: 26px; }
        }
    </style>
</head>
<body>
<div class="pagina">
    <header class="encabezado">
        <div class="logo">Fundación Ara Macao</div>
        <div class="espacio"></div>
        <form class="cerrar" action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Cerrar Sesión</button>
        </form>
    </header>
    <main class="contenido">
        <h1>Gestión de ONG</h1>
        <p class="subtitulo">
            Voluntarios, capacitaciones, emergencia, inventario y carnet con QR
        </p>
        <nav class="menu">
            <a href="{{ route('voluntarios.index') }}"
               onclick="if (window.history.length > 1) { window.history.back(); return false; }">
                ← Volver
            </a>
            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') || request()->routeIs('voluntarios.create') ? 'activo' : '' }}">
                Voluntarios
            </a>
            <a href="{{ route('admin.capacitaciones') }}"
               class="{{ request()->routeIs('admin.capacitaciones*') ? 'activo' : '' }}">
                Capacitaciones
            </a>
            <a href="{{ route('emergencias.create') }}"
               class="{{ request()->routeIs('emergencias.*') ? 'activo' : '' }}">
                Emergencias
            </a>
            <a href="{{ route('inventario.index') }}"
               class="{{ request()->routeIs('inventario.*') ? 'activo' : '' }}">
                Inventario
            </a>
            <a href="{{ route('carnet.index') }}"
               class="{{ request()->routeIs('carnet.*') ? 'activo' : '' }}">
                Carnet QR
            </a>
            <a href="{{ route('voluntarios.index') }}"
               class="{{ request()->routeIs('voluntarios.index') ? 'activo' : '' }}">
                Volver al directorio
            </a>
        </nav>
        @if(session('success'))
            <div class="mensaje exito">
                {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="mensaje error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif
        {{-- Contenido de cada módulo --}}
        @yield('content')
    </main>
</div>
</body>
</html>