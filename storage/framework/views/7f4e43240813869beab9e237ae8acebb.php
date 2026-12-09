<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Notificaciones | Fundación Ara Macao</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600&family=Crimson+Pro:wght@400;600&display=swap" rel="stylesheet">
    <style>
      :root {
        --azul: #1F3A73;
        --azul-oscuro: #162b57;
        --rojo: #D93A1D;
        --amarillo: #F7B52C;
        --azul-claro: #9AA9C7;
        --azul-suave: #EEF1F8;
      }

      body {
        color: var(--azul);
        font-family: 'Crimson Pro', Georgia, serif;
        font-size: 1.1rem;
      }

      h1, h3, h4, h5, .btn {
        font-family: 'Fredoka', 'Trebuchet MS', sans-serif;
      }

      .franja {
        height: 5px;
        background: linear-gradient(90deg, var(--azul) 33%, var(--rojo) 33% 66%, var(--amarillo) 66%);
      }

      .hero {
        text-align: center;
      }

      .hero .logo {
        height: 120px;
      }

      .hero h1 {
        font-size: 3rem;
        margin: .5rem 0;
        color: var(--azul);
        font-weight: 600;
      }

      .hero p {
        color: #3d5a80;
        max-width: 680px;
        margin: 0 auto;
      }

      .banner {
        height: 240px;
        border-radius: 14px;
        background: url('/imagenes/planeta.jpg') center/cover var(--azul);
      }

      .btn-ara {
        background: var(--rojo);
        color: #fff;
        border: 0;
      }

      .btn-ara:hover {
        background: #b92f16;
        color: #fff;
      }

      .notificacion {
        background: #fff;
        border: 1px solid var(--azul-claro);
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 6px rgba(31,58,115,.08);
        margin-bottom: 16px;
      }

      .notificacion-nueva {
        border-left: 5px solid var(--rojo);
      }

      .notificacion h5 {
        color: var(--azul);
        font-weight: 600;
      }

      .notificacion p {
        color: #555;
        margin-bottom: 8px;
      }

      .estado-notificacion {
        background: var(--azul-suave);
        color: var(--azul);
        border-radius: 20px;
        padding: 5px 12px;
        font-size: .85rem;
      }

      .sin-notificaciones {
        background: var(--azul-suave);
        border: 1px solid var(--azul-claro);
        border-radius: 12px;
        padding: 35px 20px;
        text-align: center;
        color: var(--azul);
      }

      .sin-notificaciones h5 {
        font-weight: 600;
      }

      @media (max-width: 576px) {
        .hero .logo {
          height: 95px;
        }

        .hero h1 {
          font-size: 2.3rem;
        }

        .banner {
          height: 165px;
        }
      }
    </style>
  </head>
  <body class="bg-white">
    <?php
      $notificaciones = collect($notificaciones ?? []);
    ?>

    <nav class="navbar navbar-expand-md navbar-dark" style="background:#1F3A73;">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?php echo e(route('voluntario.inicio')); ?>" style="font-family:'Fredoka','Trebuchet MS',sans-serif;">
          <img src="<?php echo e(asset('imagenes/logo.png')); ?>" alt="Logo Ara Macao" height="36">
          Ara Macao
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal" aria-controls="menuPrincipal" aria-expanded="false" aria-label="Abrir menú">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuPrincipal">
          <ul class="navbar-nav ms-auto align-items-md-center gap-md-2" style="font-family:'Fredoka','Trebuchet MS',sans-serif;">
            <li class="nav-item">
              <a class="nav-link active fw-semibold" href="<?php echo e(route('voluntario.inicio')); ?>">Notificaciones</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?php echo e(route('voluntario.datos')); ?>">Gestionar mi registro</a>
            </li>
            <li class="nav-item">
              <form action="<?php echo e(route('logout')); ?>" method="POST" class="m-0">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-sm px-3" style="background:#F7B52C;color:#1a1a1a;">Cerrar sesión</button>
              </form>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <div class="franja"></div>

    <div class="container py-4">
      <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
      <?php endif; ?>

      <section class="hero">
        <img src="<?php echo e(asset('imagenes/logo.png')); ?>" alt="Logo Fundación Ara Macao" class="logo">
        <h1>Notificaciones</h1>
        <p class="fw-light mb-4">
          Mantente informado sobre tus capacitaciones y actividades de voluntariado.
        </p>
        <div class="banner" role="img" aria-label="Voluntarios unidos"></div>
      </section>

      <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 my-4">
        <div>
          <h3 class="mb-0">Mis notificaciones</h3>
          <small class="text-secondary">Aquí encontrarás los avisos enviados por la administración.</small>
        </div>
        <a href="<?php echo e(route('voluntario.datos')); ?>" class="btn btn-ara px-4 py-2">
          Gestionar mi registro
        </a>
      </div>

      <?php $__empty_1 = true; $__currentLoopData = $notificaciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notificacion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php
          $capacitacion = $notificacion->capacitacion;
          $leida = (bool) $notificacion->leida;
          $estado = $notificacion->estado ?? 'pendiente';
          $etiquetasEstado = [
              'pendiente' => 'Pendiente',
              'atendido' => 'Atendido',
              'finalizado' => 'Finalizado',
          ];
        ?>

        <?php if($capacitacion): ?>
          <article class="notificacion <?php echo e($leida ? '' : 'notificacion-nueva'); ?>">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
              <h5 class="mb-0"><?php echo e($capacitacion->curso); ?></h5>
              <span class="estado-notificacion"><?php echo e($etiquetasEstado[$estado] ?? 'Pendiente'); ?></span>
            </div>

            <p class="mt-3"><strong>Persona:</strong> <?php echo e($capacitacion->persona?->nombre ?? 'No disponible'); ?></p>
            <p><strong>Institucion:</strong> <?php echo e($capacitacion->institucion); ?></p>
            <p><strong>Fecha:</strong> <?php echo e(\Illuminate\Support\Carbon::parse($capacitacion->fecha)->format('d/m/Y')); ?></p>

            <?php if($capacitacion->certificado): ?>
              <p class="mb-0">
                <strong>Certificado:</strong>
                <a href="<?php echo e(asset('storage/' . $capacitacion->certificado)); ?>" target="_blank" rel="noopener">Ver certificado</a>
              </p>
            <?php endif; ?>

            <small class="text-secondary d-block mt-3">Recibida: <?php echo e($notificacion->created_at?->format('d/m/Y H:i')); ?></small>

            <div class="d-flex flex-wrap gap-2 justify-content-end mt-3 pt-3 border-top">
              <form action="<?php echo e(route('voluntario.notificaciones.estado', $notificacion->id)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PATCH'); ?>
                <input type="hidden" name="estado" value="atendido">
                <button type="submit" class="btn btn-outline-success btn-sm">Atendido</button>
              </form>

              <form action="<?php echo e(route('voluntario.notificaciones.estado', $notificacion->id)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PATCH'); ?>
                <input type="hidden" name="estado" value="finalizado">
                <button type="submit" class="btn btn-outline-primary btn-sm">Finalizado</button>
              </form>

              <form action="<?php echo e(route('voluntario.notificaciones.destroy', $notificacion->id)); ?>" method="POST" onsubmit="return confirm('¿Eliminar esta notificacion de tu lista?');">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
              </form>
            </div>
          </article>
        <?php endif; ?>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="sin-notificaciones">
          <h5>No tienes notificaciones por el momento</h5>
          <p class="mb-0">
            Cuando la administración te asigne una capacitación o actividad, aparecerá aquí.
          </p>
        </div>
      <?php endif; ?>

      <?php if($notificaciones->isNotEmpty() && $notificaciones->every(fn ($notificacion) => !$notificacion->capacitacion)): ?>
        <div class="sin-notificaciones">
          <h5>No tienes notificaciones por el momento</h5>
          <p class="mb-0">Cuando la administracion registre una capacitacion a tu nombre, aparecera aqui.</p>
        </div>
      <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
<?php /**PATH C:\laragon\www\Ara_Macao\resources\views/voluntarios/index.blade.php ENDPATH**/ ?>