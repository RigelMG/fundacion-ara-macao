

<?php $__env->startSection('title', 'Carnet QR'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .carnet-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 25px; }
    .caja-foto { background: #eef0f5; border: 1px solid #ddd; border-radius: 6px; padding: 12px; display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
    .btn-archivo { background: #ddd; border: 1px solid #999; border-radius: 4px; padding: 7px 14px; cursor: pointer; font-family: Georgia, serif; font-size: 14px; color: #111; }
    .btn-archivo:hover { background: #ccc; }
    .nombre-archivo { font-size: 12px; color: #333; }
    .btn-secundario { background: white; border: 1px solid #9aa8c1; border-radius: 4px; padding: 6px 14px; cursor: pointer; font-family: Georgia, serif; font-size: 13px; }
    .btn-verde { background: #2e7d4f; color: white; border: none; border-radius: 4px; padding: 8px 18px; cursor: pointer; font-family: Georgia, serif; font-size: 14px; }
    .btn-verde:hover { background: #256640; }
    .nota { font-size: 13px; margin: 15px 0; }

    /* Carnet */
    .carnet-zona { display: flex; justify-content: center; margin-top: 30px; padding-bottom: 20px; }
    .carnet { width: 240px; border: 1px solid #bbb; border-radius: 6px; background: white; overflow: hidden; box-shadow: 0 2px 6px #aaa; text-align: center; }
    .carnet-cabecera { background: #1c376d; color: white; padding: 8px 6px 6px; border-bottom: 4px solid #db321c; }
    .carnet-cabecera strong { display: block; font-size: 14px; }
    .carnet-cabecera span { font-size: 10px; }
    .carnet-foto { width: 120px; height: 145px; margin: 15px auto 10px; border: 1px solid #999; background: #f0f0f0; display: flex; align-items: center; justify-content: center; font-size: 12px; color: #777; overflow: hidden; }
    .carnet-foto img { width: 100%; height: 100%; object-fit: cover; }
    .carnet-nombre { font-size: 14px; margin: 5px 10px 2px; }
    .carnet-id { font-size: 9px; letter-spacing: 1px; color: #333; }
    .carnet-rol { font-size: 10px; margin-top: 4px; color: #555; }
    .carnet-qr { margin: 10px auto 12px; width: 80px; }
    .carnet-qr svg { width: 80px; height: 80px; }

    @media (max-width: 650px) {
        .carnet-grid { grid-template-columns: 1fr; }
    }

    @media print {
        body { background: white; padding: 0; }
        .encabezado, h1, .subtitulo, .menu, .mensaje, .formulario { display: none !important; }
        .pagina { box-shadow: none; min-height: 0; }
        .contenido { padding: 0; }
        .carnet-zona { margin-top: 0; }
        .carnet { box-shadow: none; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
</style>

<section class="formulario">

    <h2>Carnet de identificación</h2>

    <?php if($voluntarios->isEmpty()): ?>

        <p>No hay voluntarios registrados. <a href="<?php echo e(route('voluntarios.create')); ?>">Registrar un voluntario</a></p>

    <?php else: ?>

        <div class="carnet-grid">

            
            <div>
                <form action="<?php echo e(route('carnet.index')); ?>" method="GET">
                    <div class="campo" style="margin-bottom:10px;">
                        <label>Persona</label>
                        <select name="voluntario" onchange="this.form.submit()">
                            <?php $__currentLoopData = $voluntarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($v->id); ?>"
                                    <?php echo e($voluntario && $voluntario->id == $v->id ? 'selected' : ''); ?>>
                                    <?php echo e($v->nombre); ?> <?php echo e($v->apellido); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                </form>

                <?php if($voluntario && $voluntario->foto): ?>
                    <form action="<?php echo e(route('carnet.quitar', $voluntario->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn-secundario"
                            onclick="return confirm('¿Desea quitar la foto de este carnet?')">
                            Quitar foto
                        </button>
                    </form>
                <?php endif; ?>
            </div>

            
            <div>
                <label>Foto del carnet</label>
                <?php if(session('success')): ?>
    <div class="alert alert-success">
        <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>

<?php if($errors->has('foto')): ?>
    <div class="alert alert-danger">
        <?php echo e($errors->first('foto')); ?>

    </div>
<?php endif; ?>
                <?php if($voluntario): ?>
                <form action="<?php echo e(route('carnet.foto', $voluntario->id)); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>

                    <div class="caja-foto">
                        <label for="foto" class="btn-archivo" id="textoBoton" style="margin:0;">
                            <?php echo e($voluntario->foto ? 'Cambiar foto' : 'Elegir archivo'); ?>

                        </label>
                        <input type="file" name="foto" id="foto" accept="image/png, image/jpeg, image/webp"
                               style="display:none;">

                        <span class="nombre-archivo" id="nombreArchivo">
                            <?php echo e($voluntario->foto ? 'Foto guardada' : 'No se ha seleccionado ningún archivo'); ?>

                        </span>

                        <button type="submit" class="btn-verde" id="btnGuardar" style="display:none;">
                            Guardar foto
                        </button>
                    </div>
                </form>
                <?php endif; ?>
            </div>

        </div>

        <p class="nota">
            El QR contiene los datos de la persona: al escanearlo con la cámara del teléfono se muestra su información
        </p>

        <button type="button" class="btn-verde" onclick="window.print()">Imprimir Carnet</button>

    <?php endif; ?>

</section>


<?php if($voluntario): ?>

<div class="carnet-zona">

    <div class="carnet">

        <div class="carnet-cabecera">
            <strong>Fundación Ara Macao</strong>
            <span>Carnet de voluntario</span>
        </div>

        <div class="carnet-foto">
            <?php if($voluntario->foto): ?>
<img src="<?php echo e(\Illuminate\Support\Facades\Storage::disk('public')->url($voluntario->foto)); ?>"
     alt="Foto de <?php echo e($voluntario->nombre); ?>">
            <?php else: ?>
                Sin foto
            <?php endif; ?>
        </div>

        <div class="carnet-nombre"><?php echo e($voluntario->nombre); ?> <?php echo e($voluntario->apellido); ?></div>
        <div class="carnet-id">VOLUNTARIO · ID <?php echo e($codigo); ?></div>
        <div class="carnet-rol">Voluntario</div>

        <div class="carnet-qr">
            <?php echo QrCode::size(80)->margin(0)->generate($datosQr); ?>

        </div>

    </div>

</div>

<?php endif; ?>

<script>
    const inputFoto = document.getElementById('foto');

    if (inputFoto) {
        inputFoto.addEventListener('change', function () {
            const nombre = document.getElementById('nombreArchivo');
            const boton = document.getElementById('btnGuardar');

            if (this.files.length > 0) {
                const archivo = this.files[0];
                const mb = (archivo.size / 1048576).toFixed(1);

                let texto = archivo.name;
                if (texto.length > 22) {
                    texto = texto.substring(0, 12) + '...' + texto.slice(-8);
                }

                nombre.textContent = texto + ' (' + mb + 'M)';
                document.getElementById('textoBoton').textContent = 'Cambiar foto';
                boton.style.display = 'inline-block';
            }
        });
    }
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Ara_Macao\resources\views/admin/carnet.blade.php ENDPATH**/ ?>