<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Fundacion Ara Macao</title>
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
      <strong>Registrate</strong>
    </div>
    </header>
     <section class="row g-0 bg-white">
     <div class="col-md-6 bg-light p-4 d-flex align-items-center justify-content-center">
   <div class="card shadow-sm rounded-3 w-100" style="max-width: 400px;">
   <div class="card-body p-4">
   <div class="d-flex justify-content-between align-items-center mb-4 ">
    <a href="<?php echo e(route('login')); ?>" class="text-dark fw-semibold text-decoration-none"> Iniciar Sesion </a>
    <a href="<?php echo e(route('registro')); ?>" class="btn rounded-pill text-white" style="background-color: #1c376f;">  Registrate </a>
  </div>
  <form action="<?php echo e(route('registro.store')); ?>" method="POST">
    <?php echo csrf_field(); ?>
      <div class="mb-3">
          <label for="name" class="form-label">
              Nombre completo
          </label>
          <input type="text"
                 class="form-control"
                 id="name"
                 name="name"
                 placeholder="Ingrese su nombre completo"
                 value="<?php echo e(old('name')); ?>"
                 minlength="3" maxlength="100"
                 pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ]+([ '-][A-Za-zÁÉÍÓÚÜÑáéíóúüñ]+)*"
                 title="Use letras, tildes, espacios o guiones."
                 autocomplete="name" required>
          <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
      <div class="mb-3">
          <label for="usuario" class="form-label">
              Usuario
          </label>
          <input type="text"
                 class="form-control"
                 id="usuario"
                 name="usuario"
                 placeholder="Cree un nombre de usuario"
                 value="<?php echo e(old('usuario')); ?>"
                 minlength="4" maxlength="20"
                 pattern="[A-Za-z0-9._-]+"
                 title="Use de 4 a 20 caracteres: letras, números, punto, guion o guion bajo."
                 autocomplete="username" required>
          <?php $__errorArgs = ['usuario'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
      <div class="mb-3">
          <label for="email" class="form-label">
              Correo
          </label>
          <input type="email"
                 class="form-control"
                 id="email"
                 name="email"
                 placeholder="ejemplo@gmail.com"
                 value="<?php echo e(old('email')); ?>"
                 maxlength="255" autocomplete="email" required>
          <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
      <div class="mb-3">
          <label for="password" class="form-label">
              Contraseña
          </label>
          <input type="password"
                 class="form-control"
                 id="password"
                 name="password"
                 placeholder="Cree una contraseña"
                 minlength="8" autocomplete="new-password" required>
          <div class="form-text">Mínimo 8 caracteres. Debe iniciar con mayúscula e incluir minúscula, número y símbolo.</div>
          <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
      <div class="mb-4">
          <label for="password_confirmation" class="form-label">
              Confirmar contraseña
          </label>
          <input type="password"
                 class="form-control"
                 id="password_confirmation"
                 name="password_confirmation"
                 placeholder="Repita su contraseña"
                 minlength="8" autocomplete="new-password" required>
          <?php $__errorArgs = ['password_confirmation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
      <div class="text-center">
          <button type="submit"
                  class="btn text-white px-5 rounded-pill"
                  style="background-color: #1c376f;">
              Registrarse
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
                  style="height: 100%; min-height: 450px; object-fit: cover;">
         </div>
     </section>
        </div>
    </main>
</body>
</html><?php /**PATH C:\laragon\www\Ara_Macao\resources\views/registro.blade.php ENDPATH**/ ?>