<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Capacitaciones | Gestion de ONG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color: #eeebeb;">

<main class="container py-4">
    <div class="bg-white shadow-sm">
        <header class="row g-0">
            <div class="col-5 col-md-4 text-white p-3" style="background-color: #213769;">
                <strong class="fs-5">Ara Macao</strong>
            </div>

            <div class="d-none d-md-block col-md-5" style="background-color: #df351c;"></div>

            <div class="col-7 col-md-3 text-end p-2" style="background-color: #ffb321;">
                <form action="<?php echo e(route('logout')); ?>" method="POST" class="m-0">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-outline-light rounded-pill fw-semibold">
                        Cerrar Sesion
                    </button>
                </form>
            </div>
        </header>

        <section class="p-4">
            <h1 class="fw-bold mb-0" style="font-family: Georgia, serif;">
                Gestion de ONG
            </h1>

            <p style="font-family: Georgia, serif;">
                Voluntarios, capacitaciones, emergencia, inventario y carnet con QR
            </p>

            <div class="d-flex flex-wrap gap-3 mb-4">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-outline-primary px-4">
                    Voluntarios
                </a>

                <a href="<?php echo e(route('admin.capacitaciones')); ?>" class="btn text-white px-4" style="background-color: #213769;">
                    Capacitaciones
                </a>

                <a href="<?php echo e(route('emergencias.create')); ?>" class="btn btn-outline-primary px-3">
                    Emergencias
                </a>

                <a href="<?php echo e(route('inventario.index')); ?>" class="btn btn-outline-primary px-3">
                    Inventario
                </a>

                <a href="<?php echo e(route('carnet.index')); ?>" class="btn btn-outline-primary px-3">
                    Carnet QR
                </a>

                 <a href="<?php echo e(route('voluntarios.index')); ?>"
       class="btn btn-outline-primary">
        Volver al directorio
    </a>
            </div>

            <?php if(session('success')): ?>
                <div class="alert alert-success">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <p class="mb-1"><?php echo e($error); ?></p>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm rounded-3 mt-3">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-4" style="font-family: Georgia, serif;">
                        Subir curso o capacitacion
                    </h4>

                    <form action="<?php echo e(route('admin.capacitaciones.store')); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>

                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Persona</label>
                                <select name="persona_id" class="form-select" required>
                                    <option value="">Seleccione una persona</option>
                                    <?php $__currentLoopData = $personas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $persona): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($persona->id); ?>" <?php echo e(old('persona_id') == $persona->id ? 'selected' : ''); ?>>
                                            <?php echo e($persona->nombre); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Curso o capacitacion</label>
                                <input type="text" name="curso" class="form-control" value="<?php echo e(old('curso')); ?>" minlength="2" maxlength="150" required>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Institucion</label>
                                <input type="text" name="institucion" class="form-control" value="<?php echo e(old('institucion')); ?>" minlength="2" maxlength="150" required>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Fecha</label>
                                <input type="date" name="fecha" class="form-control" value="<?php echo e(old('fecha')); ?>" required>
                            </div>
                        </div>

                        <div class="mt-3">
                            <label class="form-label">Certificado (opcional)</label>
                            <input type="file" name="certificado" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        </div>

                        <div class="text-end mt-4">
                            <button type="submit" class="btn text-white px-4" style="background-color: #213769;">
                                Guardar capacitacion
                            </button>
                        </div>
                    </form>

                    <h5 class="fw-bold mt-4 mb-3" style="font-family: Georgia, serif;">
                        Capacitaciones registradas
                    </h5>

                   
<div class="border rounded-3 p-3" style="min-height: 140px;">

    <?php $__empty_1 = true; $__currentLoopData = $capacitaciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $capacitacion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

        <div class="border-bottom py-3">

            <div class="row align-items-center g-3">

                <div class="col-md-3">
                    <strong>Persona</strong>
                    <p class="mb-0 text-muted">
                        <?php echo e($capacitacion->persona?->nombre ?? 'Sin persona vinculada'); ?>

                    </p>
                </div>

                <div class="col-md-3">
                    <strong>Curso o capacitación</strong>
                    <p class="mb-0 text-muted">
                        <?php echo e($capacitacion->curso); ?>

                    </p>
                </div>

                <div class="col-md-2">
                    <strong>Institución</strong>
                    <p class="mb-0 text-muted">
                        <?php echo e($capacitacion->institucion); ?>

                    </p>
                </div>

                <div class="col-md-2">
                    <strong>Fecha</strong>
                    <p class="mb-0 text-muted">
                        <?php echo e(\Carbon\Carbon::parse($capacitacion->fecha)->format('d/m/Y')); ?>

                    </p>
                </div>

                <div class="col-md-2">
                    <strong>Certificado</strong>

                    <?php if($capacitacion->certificado): ?>
                        <a href="<?php echo e(asset('storage/' . $capacitacion->certificado)); ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn btn-sm btn-outline-primary mt-1">
                            Ver certificado
                        </a>
                    <?php else: ?>
                        <p class="mb-0 text-muted">No adjuntado</p>
                    <?php endif; ?>
                </div>

            </div>

        </div>

    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

        <p class="text-muted mb-0">
            Todavía no hay capacitaciones registradas.
        </p>

    <?php endif; ?>

</div>

                </div>
            </div>

        </section>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH C:\laragon\www\Ara_Macao\resources\views/admin/capacitaciones.blade.php ENDPATH**/ ?>