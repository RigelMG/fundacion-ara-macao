<?php $__env->startSection('title', 'Registrar Emergencia'); ?>

<?php $__env->startSection('content'); ?>

<section class="formulario">

    <h2>Registrar Emergencia Atendida</h2>

    <form action="<?php echo e(route('emergencias.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>

        <div class="fila cuatro">

            <div class="campo">
                <label>Fecha</label>
                <input type="date" name="fecha" value="<?php echo e(old('fecha')); ?>" required>
            </div>

            <div class="campo">
                <label>Tipo</label>
                <select name="tipo" required>
                    <option value="">Seleccione</option>
                    <?php $__currentLoopData = ['Inundación', 'Incendio', 'Terremoto', 'Deslizamiento', 'Otro']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tipo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($tipo); ?>" <?php echo e(old('tipo') == $tipo ? 'selected' : ''); ?>>
                            <?php echo e($tipo); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="campo">
                <label>Lugar</label>
                <input type="text" name="lugar" value="<?php echo e(old('lugar')); ?>" minlength="3" maxlength="150" required>
            </div>

            <div class="campo">
                <label>Personas Atendidas</label>
                <input type="number" name="personas" min="1" max="1000000" step="1"
                       class="sin-flechas"
                       placeholder="Ingrese la cantidad"
                       value="<?php echo e(old('personas')); ?>" required>
            </div>

        </div>

        <div class="campo">
            <label>Descripción</label>
            <textarea name="descripcion" minlength="10" maxlength="5000" required><?php echo e(old('descripcion')); ?></textarea>
        </div>

        <div class="campo">
            <label>Participantes</label>

            <div class="participantes">
                <?php $__currentLoopData = $voluntarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $voluntario): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label>
                        <input type="checkbox"
                               name="participantes[]"
                               value="<?php echo e($voluntario->id); ?>"
                               <?php echo e(in_array($voluntario->id, old('participantes', [])) ? 'checked' : ''); ?>>
                        <?php echo e($voluntario->nombre); ?> <?php echo e($voluntario->apellido); ?>

                    </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <?php if($voluntarios->isEmpty()): ?>
                    No hay voluntarios registrados.
                <?php endif; ?>
            </div>
        </div>

         <?php $__errorArgs = ['participantes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
    <div class="text-danger mt-2">
        <?php echo e($message); ?>

    </div>
<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

<?php $__errorArgs = ['participantes.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
    <div class="text-danger mt-2">
        <?php echo e($message); ?>

    </div>
<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        <button type="submit" class="btn-registrar">Registrar</button>
        <a href="<?php echo e(route('emergencias.index')); ?>" style="margin-left:10px; font-size:14px;">Ver historial</a>

    </form>

</section>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Ara_Macao\resources\views/admin/emergencias.blade.php ENDPATH**/ ?>