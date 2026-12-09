<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Editar voluntario | Fundación Ara Macao</title>
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600&family=Crimson+Pro:wght@400;600&display=swap" rel="stylesheet">
<style>
:root{
  --navy:#1F3A73; --red:#D93A1D; --yel:#F7B52C;
  --paper:#EFEEEE; --card:#fff; --ink:#1a1a1a; --line:#CFCFD6;
  --head:'Fredoka','Trebuchet MS',sans-serif; --body:'Crimson Pro',Georgia,serif;
}
*{box-sizing:border-box}
body{margin:0;background:var(--paper);color:var(--ink);font:400 1.1rem/1.5 var(--body)}
input,select,textarea,button{font:inherit;color:inherit}
:focus-visible{outline:3px solid var(--yel);outline-offset:2px}
.topbar{display:flex;align-items:center;gap:.7rem;background:var(--navy);color:#fff;padding:8px clamp(16px,4vw,40px);font:500 1.3rem var(--head)}
.topbar img{height:36px}
.franja{height:5px;background:linear-gradient(90deg,var(--navy) 33%,var(--red) 33% 66%,var(--yel) 66%)}
main{max-width:640px;margin:0 auto;padding:32px clamp(16px,4vw,40px) 60px}
h1{font:600 clamp(1.9rem,5vw,2.6rem)/1.1 var(--head);color:var(--navy);margin:0 0 20px}
.panel{background:var(--card);border:1px solid var(--line);border-radius:14px;padding:24px}
label{display:block;font:500 .98rem var(--head);margin-top:14px}
form > label:first-of-type{margin-top:0}
.foto-actual{display:flex;align-items:center;gap:14px;flex-wrap:wrap;margin:7px 0 10px}
.foto-actual img{width:82px;height:100px;object-fit:cover;border:1px solid var(--line);border-radius:8px;background:#fff}
.foto-actual .sin-foto{width:82px;height:100px;display:flex;align-items:center;justify-content:center;text-align:center;padding:6px;border:1px dashed var(--line);border-radius:8px;color:#666;font-size:.9rem}
input[type=file]{cursor:pointer}
label input,label select,label textarea{display:block;width:100%;margin-top:5px;font:400 1.05rem var(--body);border:1.5px solid var(--line);background:#fff;border-radius:9px;padding:9px 12px}
.row2{display:grid;grid-template-columns:1fr 1fr;gap:0 16px}
.error{background:#fdecea;border:1px solid var(--red);color:#8a2412;border-radius:9px;padding:10px 14px;margin-bottom:16px}
.error ul{margin:0;padding-left:1.2rem}
.actions{display:flex;flex-wrap:wrap;gap:10px;justify-content:flex-end;margin-top:24px}
.btn{display:inline-block;border:0;background:var(--navy);color:#fff;font:500 1rem var(--head);border-radius:9px;padding:9px 18px;cursor:pointer;text-decoration:none}
.btn:hover{background:#162b57}
.btn.ghost{background:none;color:var(--ink);box-shadow:0 0 0 1.5px var(--line) inset}
.btn.ghost:hover{background:#eceaf0}
@media (max-width:520px){.row2{grid-template-columns:1fr}}
</style>
</head>
<body>
<header class="topbar"><img src="/imagenes/logo.png" alt="Logo Ara Macao"> Fundación Ara Macao</header>
<div class="franja"></div>
<main>
    <h1>Editar voluntario</h1>
    <div class="panel">
        <?php if($errors->any()): ?>
            <div class="error"><ul><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div>
        <?php endif; ?>
        <form action="<?php echo e(route('voluntarios.update', $voluntario->id)); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <label for="nombre">Nombre completo
                <input type="text" name="nombre" id="nombre" minlength="3" maxlength="80" pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ]+([ '-][A-Za-zÁÉÍÓÚÜÑáéíóúüñ]+)*" value="<?php echo e(old('nombre', trim($voluntario->nombre . ' ' . $voluntario->apellido))); ?>" required>
            </label>
            <label for="descripcion">Sobre el voluntario
                <textarea name="descripcion" id="descripcion" rows="2" maxlength="220"><?php echo e(old('descripcion', $voluntario->descripcion)); ?></textarea>
            </label>
            <div class="row2">
                <label for="area_id">Área de voluntariado
                    <select name="area_id" id="area_id">
                        <option value="">Seleccione un área</option>
                        <?php $__currentLoopData = $areas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($a->id); ?>" <?php echo e(old('area_id', $voluntario->area_id) == $a->id ? 'selected' : ''); ?>><?php echo e($a->nombre); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </label>
                <label for="telefono">Teléfono
                    <input type="tel" name="telefono" id="telefono" inputmode="numeric" minlength="8" maxlength="8" pattern="[0-9]{8}" value="<?php echo e(old('telefono', $voluntario->telefono)); ?>">
                </label>
            </div>
            <label for="experiencia">Nivel de experiencia
                <select name="experiencia" id="experiencia" required>
                    <?php $exp = old('experiencia', $voluntario->experiencia ?? 2); ?>
                    <option value="1" <?php echo e($exp == 1 ? 'selected' : ''); ?>>1 de 5: Sin experiencia</option>
                    <option value="2" <?php echo e($exp == 2 ? 'selected' : ''); ?>>2 de 5: Básica</option>
                    <option value="3" <?php echo e($exp == 3 ? 'selected' : ''); ?>>3 de 5: Intermedia</option>
                    <option value="4" <?php echo e($exp == 4 ? 'selected' : ''); ?>>4 de 5: Avanzada</option>
                    <option value="5" <?php echo e($exp == 5 ? 'selected' : ''); ?>>5 de 5: Experta</option>
                </select>
            </label>
            <label for="disponible">Disponibilidad
                <select name="disponible" id="disponible" required>
                    <option value="1" <?php echo e((string) old('disponible', $voluntario->disponible ? 1 : 0) === '1' ? 'selected' : ''); ?>>Disponible</option>
                    <option value="0" <?php echo e((string) old('disponible', $voluntario->disponible ? 1 : 0) === '0' ? 'selected' : ''); ?>>No disponible</option>
                </select>
            </label>

            <label>Fotografía del voluntario (opcional)</label>
            <div class="foto-actual">
                <?php if($voluntario->foto): ?>
                    <img src="<?php echo e(\Illuminate\Support\Facades\Storage::disk('public')->url($voluntario->foto)); ?>"
                         alt="Fotografía actual de <?php echo e($voluntario->nombre); ?>">
                    <span>Fotografía actual</span>
                <?php else: ?>
                    <div class="sin-foto">Sin fotografía</div>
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
            <div class="actions">
                <a class="btn ghost" href="<?php echo e(route('voluntarios.index')); ?>">Cancelar</a>
                <button type="submit" class="btn">Actualizar voluntario</button>
            </div>
        </form>
    </div>
</main>
</body>
</html>
<?php /**PATH C:\laragon\www\Ara_Macao\resources\views/admin/voluntarios_editar.blade.php ENDPATH**/ ?>