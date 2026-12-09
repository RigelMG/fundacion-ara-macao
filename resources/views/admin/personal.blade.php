<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Disponibilidad | Fundación Ara Macao</title>
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600&family=Crimson+Pro:wght@400;600&display=swap" rel="stylesheet">
<style>
:root{--navy:#1F3A73;--red:#D93A1D;--yel:#F7B52C;--paper:#EFEEEE;--line:#CFCFD6;--head:'Fredoka','Trebuchet MS',sans-serif;--body:'Crimson Pro',Georgia,serif}
*{box-sizing:border-box}
body{margin:0;background:var(--paper);font:400 1.1rem/1.4 var(--body);color:#1a1a1a}
.topbar{display:flex;align-items:center;gap:.7rem;background:var(--navy);color:#fff;padding:8px clamp(16px,4vw,40px);font:500 1.3rem var(--head)}
.topbar img{height:36px}
.topbar a{margin-left:auto;color:#fff;font:500 1rem var(--head);text-decoration:none}
.franja{height:5px;background:linear-gradient(90deg,var(--navy) 33%,var(--red) 33% 66%,var(--yel) 66%)}
main{max-width:1100px;margin:0 auto;padding:28px clamp(16px,4vw,40px) 60px}
h1{font:600 clamp(1.8rem,5vw,2.4rem) var(--head);color:var(--navy);margin:0 0 20px}
h2{font:500 1.3rem var(--head);margin:28px 0 10px;display:flex;align-items:center;gap:10px}
.cont{font-size:.9rem;padding:2px 12px;border-radius:20px;color:#fff}
.ok .cont{background:#1e6b34}.no .cont{background:var(--red)}
.lista{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:12px}
.item{background:#fff;border:1px solid var(--line);border-left:6px solid;border-radius:10px;padding:12px 14px;display:flex;gap:12px;align-items:center;text-decoration:none;color:inherit}
.ok .item{border-left-color:#1e6b34}.no .item{border-left-color:var(--red)}
.item:hover{box-shadow:0 3px 10px rgba(31,58,115,.15)}
.item img,.sf{width:48px;height:48px;border-radius:50%;object-fit:cover;background:#EEF1F8;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:.7rem;color:#9AA9C7}
.item b{font:500 1rem var(--head);display:block}
.item small{color:#3d5a80}
.vacio{color:#3d5a80}
</style>
</head>
<body>
<header class="topbar">
    <img src="{{ asset('imagenes/logo.png') }}" alt="Logo"> Panel del supervisor
    <a href="{{ route('voluntarios.index') }}">Volver al directorio</a>
    <a href="{{ route('admin.dashboard') }}">Panel administrativo</a>
</header>
<div class="franja"></div>

<main>
    @if(session('success'))
        <div style="background:#d4edda;color:#155724;padding:10px 14px;border-radius:8px;margin-bottom:16px;">
            {{ session('success') }}
        </div>
    @endif

    <h1>Disponibilidad de voluntarios</h1>

    @foreach ([['Disponibles', $disponibles, 'ok'], ['No disponibles', $noDisponibles, 'no']] as [$titulo, $lista, $clase])
        <section class="{{ $clase }}">
            <h2>{{ $titulo }} <span class="cont">{{ $lista->count() }}</span></h2>
            <div class="lista">
                @forelse ($lista as $v)
                    <a class="item" href="{{ route('admin.personal.show', $v->id) }}">
                        @if ($v->foto)
                            <img src="{{ filter_var($v->foto, FILTER_VALIDATE_URL) ? $v->foto : asset('storage/' . $v->foto) }}" alt="">
                        @else
                            <div class="sf">Sin foto</div>
                        @endif
                        <div>
                            <b>{{ trim($v->nombre . ' ' . $v->apellido) }}</b>
                            <small>{{ $v->area->nombre ?? 'Sin área' }} · {{ $v->telefono ?? 'Sin teléfono' }}</small>
                        </div>
                    </a>
                @empty
                    <p class="vacio">No hay voluntarios en esta lista.</p>
                @endforelse
            </div>
        </section>
    @endforeach
</main>
</body>
</html>
