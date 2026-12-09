<?php $__env->startSection('title', 'Inventario'); ?>

<?php $__env->startSection('content'); ?>

<section class="formulario">

    <h2>Agregar herramienta o equipo</h2>

    <form action="<?php echo e(route('inventario.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>

        <div class="fila cuatro">

            <div class="campo">
                <label>Artículo</label>
                <input type="text" name="articulo" value="<?php echo e(old('articulo')); ?>" minlength="2" maxlength="150" required>
            </div>

            <div class="campo">
                <label>Categoría</label>
                <select name="categoria" required>
                    <?php $__currentLoopData = ['Herramienta', 'Equipo', 'Primeros auxilios', 'Comunicación', 'Otro']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cat); ?>" <?php echo e(old('categoria') == $cat ? 'selected' : ''); ?>>
                            <?php echo e($cat); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

          <div class="campo">
    <label>Cantidad</label>
    <input type="number" name="cantidad" min="1" max="1000000" step="1"
           class="sin-flechas"
           value="<?php echo e(old('cantidad', 1)); ?>" required>

            </div>

            <div class="campo">
                <label>Estado</label>
                <select name="estado" required>
                    <?php $__currentLoopData = ['Bueno', 'Regular', 'Malo']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $estado): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($estado); ?>" <?php echo e(old('estado') == $estado ? 'selected' : ''); ?>>
                            <?php echo e($estado); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="campo">
                <label>Ubicación</label>
                <input type="text" name="ubicacion" value="<?php echo e(old('ubicacion')); ?>" minlength="2" maxlength="150" required>
            </div>

            <div class="campo">
                <label>Asignado a</label>
                <select name="voluntario_id">
                    <option value="">Sin asignar</option>
                    <?php $__currentLoopData = $voluntarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $voluntario): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($voluntario->id); ?>"
                            <?php echo e(old('voluntario_id') == $voluntario->id ? 'selected' : ''); ?>>
                            <?php echo e($voluntario->nombre); ?> <?php echo e($voluntario->apellido); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

        </div>

        <div class="acciones">
            <button type="submit" class="btn-registrar">Agregar</button>
        </div>

    </form>

</section>

<div style="margin-top: 25px;">

    <div class="titulo">Inventario</div>

    <div class="historial">

        <?php if($inventarios->isEmpty()): ?>

            Aún no hay artículos en el inventario.

        <?php else: ?>

            <?php $__currentLoopData = $inventarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                <div class="registro">

                    <div>
                        <p>
                            <strong><?php echo e($item->articulo); ?></strong>
                            <?php if($item->cantidad > 1): ?>
                                (x<?php echo e($item->cantidad); ?>)
                            <?php endif; ?>
                            <small>· <?php echo e($item->categoria); ?> · <?php echo e($item->estado); ?></small>
                        </p>
                        <p>
                            <?php echo e($item->voluntario
                                ? $item->voluntario->nombre . ' ' . $item->voluntario->apellido
                                : 'Sin asignar'); ?>

                            - <?php echo e($item->ubicacion); ?>

                            - <?php echo e($item->created_at->format('d/m/Y')); ?>

                        </p>
                    </div>

                    <form action="<?php echo e(route('inventario.destroy', $item->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>

                        <button class="eliminar" type="submit"
                            onclick="return confirm('¿Desea quitar este artículo del inventario?')">
                            Quitar 🗑
                        </button>
                    </form>

                </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <?php endif; ?>

    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Ara_Macao\resources\views/admin/inventario.blade.php ENDPATH**/ ?>