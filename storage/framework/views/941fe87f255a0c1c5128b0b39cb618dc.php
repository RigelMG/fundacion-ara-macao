<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bootstrap Demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    :root {
      --azul: #213769;
      --rojo: #df351c;
      --amarillo: #ffb321;
      --fondo: #eeebeb;
      --texto: #343434;
    }
    body {
      background-color: var(--fondo) !important;
      color: var(--texto) !important;
    }
    .contenedor {
      background: linear-gradient(to right, var(--azul) 0 40%, var(--rojo) 40% 75%, var(--amarillo) 75% 100%) !important;
      color: #ffffff;
      width: 100%;
      height: 70px;
      text-align: left;
      padding: 10px;
    }
    .contenedor h1 {
      color: #ffffff !important;
    }
    .m-5 {
      background-color: #ffffff !important;
      border-radius: 12px;
      box-shadow: 0 3px 12px rgba(0, 0, 0, 0.07);
      padding: 24px;
    }
    h2, h3 {
      color: var(--azul) !important;
    }
    p {
      color: #666666 !important;
    }
    label,
    .form-label {
      color: var(--texto) !important;
    }
    .form-control,
    select,
    input[type="text"],
    input[type="tel"],
    input[type="email"],
    input[type="date"] {
      background-color: #ffffff !important;
      color: var(--texto) !important;
      border: 1px solid #d7d7d7 !important;
    }
    .form-control::placeholder {
      color: #999999 !important;
    }
    .form-control:focus,
    select:focus,
    input:focus {
      border-color: var(--azul) !important;
      box-shadow: 0 0 0 0.2rem rgba(33, 55, 105, 0.15) !important;
      outline: none;
    }
    input[type="checkbox"] {
      background-color: #ffffff !important;
      border: 1px solid #b5b5b5 !important;
      accent-color: var(--azul);
    }
    input[type="checkbox"]:checked {
      background-color: var(--azul) !important;
      border-color: var(--azul) !important;
    }
    .text-danger {
      color: var(--rojo) !important;
    }
    .alert-success {
      border-left: 5px solid var(--amarillo);
    }
    .btn-solid {
      padding: 10px 36px;
      border-radius: 7px;
      border: 1px solid var(--azul) !important;
      font-weight: 600;
      width: auto;
      background: var(--azul) !important;
      background-image: none !important;
      border-color: var(--azul) !important;
      color: #ffffff !important;
    }
    .btn-solid:hover {
      background: var(--rojo) !important;
      background-image: none !important;
      border-color: var(--rojo) !important;
      color: #ffffff !important;
    }
    .areas-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 14px 16px;
      background-color: #fafafa;
      border: 1px solid #dedede;
      border-radius: 9px;
      padding: 18px 20px;
    }
    .areas-grid .form-field {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .areas-grid .form-field-content {
      display: inline;
    }
    .areas-grid label {
      margin: 0;
      cursor: pointer;
    }
    .areas-grid input[type="checkbox"] {
      width: 18px;
      height: 18px;
      margin: 0;
      flex-shrink: 0;
    }
    @media (max-width: 768px) {
      .areas-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }
</style>
</head>
<body>
<div class="contenedor">
    <h1>Ara Macao</h1>
</div>
<br>
<div class="m-5">
    <h2>Gestion de ONG</h2>
    <p>Voluntarios, capacitaciones, emergencia, inventario y carnet con QR</p>
    <h3>Registra tu voluntario</h3>
    <div class="d-flex justify-content-end align-items-center mb-3">
        <a href="<?php echo e(route('voluntario.inicio')); ?>"
           class="btn btn-outline-primary">
            Volver al directorio
        </a>
    </div>
    <br>
    <form action="<?php echo e(route('voluntario.datos.store')); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php
            $areasSeleccionadas = (array) old('areas', $persona?->areas ?? []);
        ?>
        <?php if(session('success')): ?>
            <div class="alert alert-success">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>
        <div class="row g-3 mb-3">
            <div class="col-3">
                <label for="nombre" class="form-label">Nombre completo</label>
                <input type="text" id="nombre" name="nombre" class="form-control" minlength="3" maxlength="255" pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ]+([ '-][A-Za-zÁÉÍÓÚÜÑáéíóúüñ]+)*" value="<?php echo e(old('nombre', $persona?->nombre ?? trim(($voluntario?->nombre ?? '') . ' ' . ($voluntario?->apellido ?? '')))); ?>">
                <?php $__errorArgs = ['nombre'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="text-danger"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="col-3">
                <label for="identidad" class="form-label">Número de identidad</label>
                <input type="text" id="identidad" name="identidad" class="form-control" inputmode="numeric" minlength="13" maxlength="13" pattern="[0-9]{13}" title="Ingrese exactamente 13 números, sin guiones ni espacios." value="<?php echo e(old('identidad', $persona?->identidad ?? '')); ?>">
                <?php $__errorArgs = ['identidad'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="text-danger"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="col-3">
                <label for="telefono" class="form-label">Teléfono</label>
                <input type="tel" id="telefono" name="telefono" class="form-control" inputmode="numeric" minlength="8" maxlength="8" pattern="[0-9]{8}" title="Ingrese exactamente 8 números, sin letras ni signos." value="<?php echo e(old('telefono', $persona?->telefono ?? $voluntario?->telefono ?? '')); ?>">
                <?php $__errorArgs = ['telefono'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="text-danger"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="col-3">
                <label for="correo" class="form-label">Correo</label>
                <input type="email" id="correo" name="correo" class="form-control" maxlength="255" value="<?php echo e(old('correo', $persona?->correo ?? auth()->user()->email)); ?>">
                <?php $__errorArgs = ['correo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="text-danger"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>
        <div class="row g-3 mb-4">
            <div class="col-4">
                <label for="direccion" class="form-label">Dirección</label>
                <input type="text" id="direccion" name="direccion" class="form-control" minlength="4" maxlength="255" value="<?php echo e(old('direccion', $persona?->direccion ?? '')); ?>">
                <?php $__errorArgs = ['direccion'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="text-danger"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="col-4">
                <label for="ingreso" class="form-label">Fecha de ingreso</label>
                <input type="date" id="ingreso" name="ingreso" class="form-control" value="<?php echo e(old('ingreso', $persona?->fecha_ingreso ?? now()->toDateString())); ?>">
                <?php $__errorArgs = ['ingreso'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="text-danger"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

<div class="row g-3 mb-4">
    <div class="col-6">
        <label for="genero" class="form-label">Género</label>
        <select name="genero" id="genero" class="form-control">
            <option value="">Selecciona una opción</option>
            <option value="Masculino"
                <?php echo e(old('genero', $persona?->genero) == 'Masculino' ? 'selected' : ''); ?>>
                Masculino
            </option>
            <option value="Femenino"
                <?php echo e(old('genero', $persona?->genero) == 'Femenino' ? 'selected' : ''); ?>>
                Femenino
            </option>
        
        </select>

        <?php $__errorArgs = ['genero'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="text-danger"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="col-6">
        <label for="fecha_nacimiento" class="form-label">Fecha de nacimiento</label>
        <input
            type="date"
            id="fecha_nacimiento"
            name="fecha_nacimiento"
            class="form-control"
            max="<?php echo e(now()->subDay()->toDateString()); ?>"
            value="<?php echo e(old('fecha_nacimiento', $persona?->fecha_nacimiento)); ?>"
        >

        <?php $__errorArgs = ['fecha_nacimiento'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="text-danger"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

<div class="col-12 col-md-4">
    <label for="tipo_sanguineo" class="form-label">Tipo sanguíneo</label>
    <select name="tipo_sanguineo" id="tipo_sanguineo" class="form-control">
        <option value="">Selecciona tu tipo sanguíneo</option>
        <?php $__currentLoopData = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tipo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($tipo); ?>"
                <?php echo e(old('tipo_sanguineo', $persona?->tipo_sanguineo) == $tipo ? 'selected' : ''); ?>>
                <?php echo e($tipo); ?>

            </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <?php $__errorArgs = ['tipo_sanguineo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <div class="text-danger"><?php echo e($message); ?></div>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

</div>

            <div class="col-4">
                <div class="form-field">
                    <?php $__errorArgs = ['tipo_voluntario'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="text-danger"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>
            
            <div class="foto-actual">
    <?php if($voluntario?->foto): ?>
        <img src="<?php echo e(\Illuminate\Support\Facades\Storage::disk('public')->url($voluntario->foto)); ?>"
             alt="Fotografía actual">
        <span>Fotografía actual</span>
    <?php else: ?>
        <span>Aún no has agregado una fotografía.</span>
    <?php endif; ?>
</div>
            <label for="foto">
                Cambiar fotografía
                <input type="file" name="foto" id="foto" accept="image/jpeg,image/png,image/webp">
            </label>
            <small style="display:block;color:#666;margin-top:5px;">Formatos permitidos: JPG, JPEG, PNG y WEBP. Tamaño máximo: 2 MB. Si no seleccionas otra imagen, se conservará la actual.</small>
            <?php $__errorArgs = ['foto'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="error" style="margin-top:8px;"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <br>
        <div>
            <h3>Areas en las que esta entrenado</h3>
            <div class="areas-grid">
                <div class="form-field">
                    <input type="checkbox" id="checkPrimerosAuxilios" name="areas[]" value="primeros_auxilios" class="check"
                    <?php echo e(in_array('primeros_auxilios', $areasSeleccionadas) ? 'checked' : ''); ?>>
                    <div class="form-field-content">
                        <label for="checkPrimerosAuxilios">Primeros Auxilios</label>
                    </div>
                </div>
                <div class="form-field">
                    <input type="checkbox" id="checkRescate" name="areas[]" value="rescate" class="check"
                    <?php echo e(in_array('rescate', $areasSeleccionadas) ? 'checked' : ''); ?>>
                    <div class="form-field-content">
                        <label for="checkRescate">Rescate</label>
                    </div>
                </div>
                <div class="form-field">
                    <input type="checkbox" id="checkLogistica" name="areas[]" value="logistica" class="check"
                    <?php echo e(in_array('logistica', $areasSeleccionadas) ? 'checked' : ''); ?>>
                    <div class="form-field-content">
                        <label for="checkLogistica">Logística</label>
                    </div>
                </div>
                <div class="form-field">
                    <input type="checkbox" id="checkComunicaciones" name="areas[]" value="comunicaciones" class="check"
                    <?php echo e(in_array('comunicaciones', $areasSeleccionadas) ? 'checked' : ''); ?>>
                    <div class="form-field-content">
                        <label for="checkComunicaciones">Comunicaciones</label>
                    </div>
                </div>
                <div class="form-field">
                    <input type="checkbox" id="checkAlimentacion" name="areas[]" value="alimentacion" class="check"
                    <?php echo e(in_array('alimentacion', $areasSeleccionadas) ? 'checked' : ''); ?>>
                    <div class="form-field-content">
                        <label for="checkAlimentacion">Alimentación</label>
                    </div>
                </div>
                <div class="form-field">
                    <input type="checkbox" id="checkEducacion" name="areas[]" value="educacion" class="check"
                    <?php echo e(in_array('educacion', $areasSeleccionadas) ? 'checked' : ''); ?>>
                    <div class="form-field-content">
                        <label for="checkEducacion">Educación</label>
                    </div>
                </div>
                <div class="form-field">
                    <input type="checkbox" id="checkApoyoPsicologico" name="areas[]" value="apoyo_psicologico" class="check"
                    <?php echo e(in_array('apoyo_psicologico', $areasSeleccionadas) ? 'checked' : ''); ?>>
                    <div class="form-field-content">
                        <label for="checkApoyoPsicologico">Apoyo psicológico</label>
                    </div>
                </div>
                <div class="form-field">
                    <input type="checkbox" id="checkAdministracion" name="areas[]" value="administracion" class="check"
                    <?php echo e(in_array('administracion', $areasSeleccionadas) ? 'checked' : ''); ?>>
                    <div class="form-field-content">
                        <label for="checkAdministracion">Administración</label>
                    </div>
                </div>
            </div>
            <?php $__errorArgs = ['areas'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="text-danger"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            <?php $__errorArgs = ['areas.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="text-danger"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <br>
        <div>
            <h3>Contactos de emergencia</h3>
            <div class="row g-3 mb-3">
                <div class="col-3">
                    <label for="contacto_nombre" class="form-label">Nombre</label>
                    <input type="text" id="contacto_nombre" name="contacto_nombre" class="form-control" minlength="3" maxlength="255" pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ]+([ '-][A-Za-zÁÉÍÓÚÜÑáéíóúüñ]+)*" value="<?php echo e(old('contacto_nombre', $persona?->contacto_nombre)); ?>">
                    <?php $__errorArgs = ['contacto_nombre'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="text-danger"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="col-3">
                    <label for="contacto_telefono" class="form-label">Telefono</label>
                    <input type="text" id="contacto_telefono" name="contacto_telefono" class="form-control" inputmode="numeric" minlength="8" maxlength="8" pattern="[0-9]{8}" value="<?php echo e(old('contacto_telefono', $persona?->contacto_telefono)); ?>">
                    <?php $__errorArgs = ['contacto_telefono'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="text-danger"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="col-3">
                    <label for="parentesco" class="form-label">Parentesco</label>
                    <input type="text" id="parentesco" name="parentesco" class="form-control" maxlength="50" pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ]+([ '-][A-Za-zÁÉÍÓÚÜÑáéíóúüñ]+)*" value="<?php echo e(old('parentesco', $persona?->contacto_parentesco)); ?>">
                    <?php $__errorArgs = ['parentesco'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="text-danger"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="col-3">
                    <label for="segundo_contacto" class="form-label">Segundo Contacto</label>
                    <input type="text" id="segundo_contacto" name="segundo_contacto" class="form-control" maxlength="255" value="<?php echo e(old('segundo_contacto', $persona?->segundo_contacto)); ?>">
                    <?php $__errorArgs = ['segundo_contacto'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="text-danger"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>
        </div>
        <br>
        <div class="d-flex justify-content-end">
            <button type="submit" class="btn-solid btn-styled theme-primary mt-4">Guardar</button>
        </div>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\laragon\www\Ara_Macao\resources\views/voluntarios/registra_voluntario.blade.php ENDPATH**/ ?>