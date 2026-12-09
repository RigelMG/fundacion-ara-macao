<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <main class="container py-5">
        <div class="shadow rounded-3 overflow-hidden">
            <header class="row g-0">
            <div class="col-8 col-md-5 bg-primary text-white p-3">
                    <strong>Fundacion Ara Macao </strong>
                </div>
                <div class="d-none d-md-block col-md-4 bg-danger">
                </div>
                <div class="col-4 col-md-3 bg-warning text-center p-3">
                    <strong>Iniciar Sesion</strong>
                </div>
            </header>
<section class="row g-0 bg-white">
    <div class="col-md-6 bg-light p-3 d-flex align-items-center justify-content-center">
        <div class="card shadow-sm rounded-3 w-100"
             style="max-width: 360px;">
        <div class="card-body p-4">
        <div class="d-flex align-items-center gap-5">
        <a href="<?php echo e(route('login')); ?>" class="text-dark fw-semibold text-decoration-none">Iniciar Sesión</a>
        <a href="<?php echo e(route('registro')); ?>" class="btn rounded-pill text-white" style="background-color: #1c376f;">Registrate</a>
   </div>
        <form action="<?php echo e(route('login.store')); ?>" method="POST">
         <?php echo csrf_field(); ?>
         <?php if(session('success')): ?>
    <div class="alert alert-success mt-3"><?php echo e(session('success')); ?></div>
<?php endif; ?>
         <?php if($errors->any()): ?>
    <div class="alert alert-danger mt-3">
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <p class="mb-1"><?php echo e($error); ?></p>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php endif; ?>
           <div class="mb-3">
               <label for="usuario" class="form-label">
                   Usuario
               </label>
               <input type="text"
                      class="form-control"
                      id="usuario"
                      name="usuario"
                      placeholder="Ingrese su usuario"
                      required>
           </div>
           <div class="mb-4">
               <label for="password" class="form-label">
                   Contraseña
               </label>
               <input type="password"
                      class="form-control"
                      id="password"
                      name="password"
                      placeholder="Ingrese su contraseña"
                      required>
           </div>
           <div class="text-center">
               <button type="submit"
                       class="btn btn-primary px-5 rounded-pill">
                   Acceder
               </button>
           </div>
           <div class="text-center mt-3">
               <a href="<?php echo e(route('inicio.publico')); ?>"
                  class="btn btn-outline-secondary rounded-pill px-4">
                   ← Ir a la página principal
               </a>
           </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-6 p-0">
        <img src="<?php echo e(asset('imagenes/imagen.jpg')); ?>"
             alt="Fundación Ara Macao"
             class="w-100 d-block"
             style="height: 400px; object-fit: cover;">
    </div>
   </section>
        </div>
    </main>
</body>
</html><?php /**PATH C:\laragon\www\Ara_Macao\resources\views/login.blade.php ENDPATH**/ ?>