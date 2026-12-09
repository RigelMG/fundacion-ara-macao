<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Voluntarios | Fundación Ara Macao</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600&family=Crimson+Pro:wght@400;600&display=swap" rel="stylesheet">
    <style>
      
      :root {
        --azul: #1F3A73;--azul-oscuro: #162b57;--rojo: #D93A1D;--amarillo: #F7B52C;--azul-claro: #9AA9C7;--azul-suave: #EEF1F8;
      }
      body { color: var(--azul); font-family: 'Crimson Pro', Georgia, serif; font-size: 1.1rem; }
      h1, h3, h4, h5, .btn { font-family: 'Fredoka', 'Trebuchet MS', sans-serif; }

      .franja { height: 5px; background: linear-gradient(90deg, var(--azul) 33%, var(--rojo) 33% 66%, var(--amarillo) 66%); }

      .btn-filtro { border: 1px solid var(--azul); color: var(--azul); background: transparent; }
      .btn-filtro:hover, .btn-filtro.active { background-color: var(--azul); color: #fff; }
      .btn-ara { background: var(--rojo); color: #fff; border: 0; }
      .btn-ara:hover { background: #b92f16; color: #fff; }

      .buscador { width: auto; min-width: 240px; background-color: var(--azul-suave); border: 2px solid var(--azul-claro); color: var(--azul); }
      .buscador:focus { background-color: #fff; border-color: var(--azul); box-shadow: 0 0 0 .2rem rgba(31,58,115,.15); color: var(--azul); }
      .buscador::placeholder { color: var(--azul-claro); }

      .hero { text-align: center; }
      .hero .logo { height: 120px; }
      .hero h1 { font-size: 3rem; margin: .5rem 0; color: var(--azul); font-weight: 600; }
      .hero p { color: #3d5a80; max-width: 620px; margin: 0 auto; }
      .banner { height: 240px; border-radius: 14px; background: url('/imagenes/planeta.jpg') center/cover var(--azul); }

      .tarjeta {
        border: 1px solid var(--azul-claro); border-radius: 12px; overflow: hidden; background: #fff;
        box-shadow: 0 2px 6px rgba(31,58,115,.08); height: 100%; display: flex; flex-direction: column;
        cursor: pointer; transition: transform .2s ease, box-shadow .2s ease;
      }
      .tarjeta:hover { transform: translateY(-3px); box-shadow: 0 4px 12px rgba(31,58,115,.15); }
      .tarjeta .foto, .tarjeta img { width: 100%; height: 180px; object-fit: cover; background: var(--azul-suave); }
      .sin-foto { display: flex; align-items: center; justify-content: center; color: var(--azul-claro); }
      .tarjeta .cuerpo { padding: 1.25rem; display: flex; flex-direction: column; flex: 1; }
      .tarjeta .tel { font-weight: 500; color: var(--rojo); }

      .modal-content { border-radius: 1rem; border: 0; overflow: hidden; }
     .modal-img-container {width: 100%;height: 170px;background: var(--azul-suave);overflow: hidden;display: flex;align-items: center;justify-content: center;}
      .modal-img-container img { width: auto; max-width: 100%;height: 100%;object-fit: contain; display: block;}
      .btn-claro { background: #fff; color: var(--azul-oscuro); border: 1px solid #c9d3e0; }
      .btn-claro:hover { background: #e3e9f1; }
    </style>
  </head>
  <body class="bg-white">

    <nav class="navbar navbar-expand-md navbar-dark" style="background:#1F3A73;">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?php echo e(route('admin.dashboard')); ?>" style="font-family:'Fredoka','Trebuchet MS',sans-serif;">
          <img src="/imagenes/logo.png" alt="Logo Ara Macao" height="36">
          Ara Macao
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal" aria-controls="menuPrincipal" aria-expanded="false" aria-label="Abrir menú">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuPrincipal">
          <ul class="navbar-nav ms-auto align-items-md-center gap-md-2" style="font-family:'Fredoka','Trebuchet MS',sans-serif;">
            <li class="nav-item">
              <a class="nav-link active fw-semibold" href="<?php echo e(route('voluntarios.index')); ?>">Voluntarios</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?php echo e(route('admin.dashboard')); ?>#registro-persona">Panel Administrativo</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?php echo e(route('admin.personal')); ?>">Disponibilidad</a>
            </li>
           <form action="<?php echo e(route('logout')); ?>" method="POST" class="m-0">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-sm px-3" style="background:#F7B52C;color:#1a1a1a;">Cerrar sesión</button>
              </form>
          </ul>
        </div>
      </div>
    </nav>
    <div class="franja"></div> 
    <?php
      $nombresAreas = [
          'primeros_auxilios' => 'Primeros auxilios',
          'rescate' => 'Rescate',
          'logistica' => 'Logística',
          'comunicaciones' => 'Comunicaciones',
          'alimentacion' => 'Alimentación',
          'educacion' => 'Educación',
          'apoyo_psicologico' => 'Apoyo psicológico',
          'administracion' => 'Administración',
      ];

      $datos = $voluntarios->map(function ($v) use ($nombresAreas) {
          $areasPersona = collect($v->persona?->areas ?? [])
              ->map(fn ($area) => $nombresAreas[$area] ?? $area)
              ->values();

          if ($v->area) {
              $areasPersona->push($v->area->nombre);
          }

          $foto = $v->foto;
          if ($foto && !preg_match('/^https?:\\/\\//i', $foto) && !str_starts_with($foto, '/')) {
              $foto = asset('storage/' . $foto);
          }

          return [
              'id' => $v->id,
              'nombre' => trim($v->nombre . ' ' . $v->apellido),
              'descripcion' => $v->descripcion,
              'areas' => $areasPersona->unique()->values()->all(),
              'telefono' => $v->telefono,
              'experiencia' => $v->experiencia ?? 2,
              'foto' => $foto,
          ];
      });

      $filtrosAreas = $areas->pluck('nombre')
          ->merge($datos->flatMap(fn ($v) => $v['areas']))
          ->filter()
          ->unique()
          ->sort()
          ->values();
    ?>
     
    <div class="container py-4">
      <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
      <?php endif; ?>
      <?php if($errors->any()): ?>
        <div class="alert alert-danger"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div><?php echo e($error); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
      <?php endif; ?>

      <section class="hero">
        <img src="/imagenes/logo.png" alt="Logo Fundación Ara Macao" class="logo">
        <h1>Nuestros voluntarios</h1>
        <p class="fw-light mb-4">
          Personas que dan su tiempo para construir una Honduras más unida y solidaria.
         
        </p>
        <div class="banner" role="img" aria-label="Voluntarios unidos"></div>
      </section>

      <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 my-4">
        <div class="d-flex flex-wrap gap-2" id="filtros"></div>
        <div class="d-flex flex-wrap gap-2">
          <input type="search" class="form-control buscador" id="input-buscador" placeholder="Buscar un voluntario">
          <a href="<?php echo e(route('admin.dashboard')); ?>#registro-persona" class="btn btn-ara">+ Nuevo voluntario</a>
        </div>
      </div>

      <div class="row g-4 mb-5" id="contenedor"></div>
    </div>

    <div class="modal fade" id="modal-detalle" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content p-0 shadow-lg">
          <button type="button" class="btn-close position-absolute top-0 end-0 m-3 bg-white p-2 rounded-circle shadow-sm" data-bs-dismiss="modal" aria-label="Cerrar" style="z-index: 10;"></button>

          <div class="modal-img-container">
            <img id="modal-img" src="" alt="" class="d-none">
            <div id="modal-sin-img" class="w-100 h-100 d-flex align-items-center justify-content-center text-secondary">Sin foto</div>
          </div>

          <div class="modal-body p-4">
            <h3 class="fw-bold mb-1" id="modal-nombre"></h3>
            <h5 class="mb-3" style="color: var(--rojo)" id="modal-telefono"></h5>
            <p class="text-secondary mb-3" id="modal-descripcion"></p>

            <div class="d-flex flex-wrap gap-3 text-secondary small mb-4">
              <span>Área: <strong id="modal-area" class="text-dark"></strong></span>
              <span>Experiencia: <strong id="modal-experiencia" class="text-dark"></strong></span>
            </div>

            <div class="d-flex flex-wrap align-items-center justify-content-end gap-2 pt-3 border-top">
              <form id="form-eliminar" method="POST" onsubmit="return confirm('¿Eliminar este voluntario?');">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit" class="btn btn-outline-danger px-4 py-2">Eliminar</button>
              </form>
              <a id="btn-carnet" href="#" class="btn btn-claro px-4 py-2">Ver carnet</a>
              <a id="btn-editar" href="#" class="btn btn-ara px-4 py-2">Editar</a>
              <button type="button" class="btn btn-claro px-4 py-2" data-bs-dismiss="modal">Cerrar</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      var voluntarios = <?php echo json_encode($datos, 15, 512) ?>;
      var areas = <?php echo json_encode($filtrosAreas, 15, 512) ?>;
      var rutaEditar = <?php echo json_encode(route('voluntarios.edit', ['id' => '__ID__']), 512) ?>;
      var rutaEliminar = <?php echo json_encode(route('voluntarios.destroy', ['id' => '__ID__']), 512) ?>;
      var rutaCarnet = <?php echo json_encode(route('carnet.index'), 15, 512) ?>;
      var niveles = ['', 'Sin experiencia', 'Básica', 'Intermedia', 'Avanzada', 'Experta'];

      var areaActiva = 'todos';
      var textoBusqueda = '';

      function escapar(texto) {
        var d = document.createElement('div');
        d.textContent = texto == null ? '' : texto;
        return d.innerHTML;
      }

      function cargarFiltros() {
        var html = '<button class="btn btn-filtro active" data-area="todos">Todas las áreas</button>';
        areas.forEach(function (a) {
          html += '<button class="btn btn-filtro" data-area="' + escapar(a) + '">' + escapar(a) + '</button>';
        });
        var cont = document.getElementById('filtros');
        cont.innerHTML = html;

        cont.querySelectorAll('.btn-filtro').forEach(function (boton) {
          boton.addEventListener('click', function () {
            cont.querySelectorAll('.btn-filtro').forEach(function (b) { b.classList.remove('active'); });
            boton.classList.add('active');
            areaActiva = boton.getAttribute('data-area');
            renderizar();
          });
        });
      }

      function renderizar() {
        var q = textoBusqueda.toLowerCase();
        var cont = document.getElementById('contenedor');

        var filtrados = voluntarios.filter(function (v) {
          var okArea = areaActiva === 'todos' || (v.areas || []).includes(areaActiva);
          var okTexto = (v.nombre || '').toLowerCase().includes(q) || (v.descripcion || '').toLowerCase().includes(q) || (v.areas || []).join(' ').toLowerCase().includes(q);
          return okArea && okTexto;
        });

        if (!filtrados.length) {
          cont.innerHTML = '<div class="col-12 text-center py-5"><p class="text-secondary fs-5">No se encontraron voluntarios.</p></div>';
          return;
        }

        cont.innerHTML = filtrados.map(function (v) {
          var imagen = v.foto
            ? '<img src="' + escapar(v.foto) + '" alt="' + escapar(v.nombre) + '">'
            : '<div class="foto sin-foto">Sin foto</div>';
          return '<div class="col-md-6 col-lg-4">' +
            '<div class="tarjeta" onclick="abrirDetalle(' + v.id + ')">' + imagen +
            '<div class="cuerpo">' +
            '<div class="d-flex justify-content-between align-items-start mb-2">' +
            '<h5 class="fw-bold mb-0">' + escapar(v.nombre) + '</h5>' +
            '<span class="tel">' + escapar(v.telefono || 'Sin teléfono') + '</span></div>' +
            '<span class="badge bg-light text-secondary border align-self-start mb-2">' + escapar((v.areas || []).join(', ') || 'Sin área asignada') + '</span>' +
            '<p class="text-secondary small mb-3 flex-grow-1">' + escapar(v.descripcion || ' ') + '</p>' +
            '<div class="text-secondary small pt-2 border-top">Experiencia: ' + escapar(niveles[v.experiencia] || 'No registrada') + ' (' + escapar(String(v.experiencia)) + ' de 5)</div>' +
            '</div></div></div>';
        }).join('');
      }

      function abrirDetalle(id) {
        var v = voluntarios.filter(function (x) { return x.id === id; })[0];
        if (!v) return;

        document.getElementById('modal-nombre').textContent = v.nombre;
        document.getElementById('modal-telefono').textContent = v.telefono || 'Sin teléfono';
        document.getElementById('modal-descripcion').textContent = v.descripcion || 'Sin descripción';
        document.getElementById('modal-area').textContent = (v.areas || []).join(', ') || 'Sin área asignada';
        document.getElementById('modal-experiencia').textContent = (niveles[v.experiencia] || 'No registrada') + ' (' + v.experiencia + ' de 5)';
        document.getElementById('btn-editar').href = rutaEditar.replace('__ID__', v.id);
        document.getElementById('btn-carnet').href = rutaCarnet + '?voluntario=' + encodeURIComponent(v.id);
        document.getElementById('form-eliminar').action = rutaEliminar.replace('__ID__', v.id);

        var img = document.getElementById('modal-img');
        var sin = document.getElementById('modal-sin-img');
        if (v.foto) {
          img.src = v.foto; img.classList.remove('d-none'); sin.classList.add('d-none');
        } else {
          img.removeAttribute('src'); img.classList.add('d-none'); sin.classList.remove('d-none');
        }

        bootstrap.Modal.getOrCreateInstance(document.getElementById('modal-detalle')).show();
      }

      document.getElementById('input-buscador').addEventListener('input', function (e) {
        textoBusqueda = e.target.value.trim();
        renderizar();
      });

      cargarFiltros();
      renderizar();
    </script>
  </body>
</html>
<?php /**PATH C:\laragon\www\Ara_Macao\resources\views/admin/voluntarios_lista.blade.php ENDPATH**/ ?>