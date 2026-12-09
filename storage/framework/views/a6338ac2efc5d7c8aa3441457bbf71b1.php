<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Disponibilidad | Fundación Ara Macao</title>
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600&family=Crimson+Pro:wght@400;600&display=swap" rel="stylesheet">
<style>
:root{--navy:#1F3A73;--red:#D93A1D;--yel:#F7B52C;--paper:#EFEEEE;--line:#CFCFD6;--head:'Fredoka','Trebuchet MS',sans-serif;--body:'Crimson Pro',Georgia,serif}
*{box-sizing:border-box}
body{margin:0;background:var(--paper);font:400 1.1rem/1.4 var(--body);color:#1a1a1a}
.topbar{display:flex;align-items:center;gap:.7rem;background:var(--navy);color:#fff;padding:8px clamp(16px,4vw,40px);font:500 1.3rem var(--head)}
.topbar img{height:36px}
.topbar a{margin-left:auto;color:#fff;font:500 1rem var(--head);text-decoration:none}
.franja{height:5px;background:linear-gradient(90deg,var(--navy) 33%,var(--red) 33% 66%,var(--yel) 66%)}
main{max-width:1100px;margin:0 auto;padding:28px clamp(16px,4vw,40px) 60px}
h1{font:600 clamp(1.8rem,5vw,2.4rem) var(--head);color:var(--navy);margin:0 0 20px}
h2{font:500 1.3rem var(--head);margin:28px 0 10px;display:flex;align-items:center;gap:10px}
.cont{font-size:.9rem;padding:2px 12px;border-radius:20px;color:#fff}
.ok .cont{background:#1e6b34}.no .cont{background:var(--red)}
.lista{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:12px}
.item{background:#fff;border:1px solid var(--line);border-left:6px solid;border-radius:10px;padding:12px 14px;display:flex;gap:12px;align-items:center;text-decoration:none;color:inherit}
.ok .item{border-left-color:#1e6b34}.no .item{border-left-color:var(--red)}
.item:hover{box-shadow:0 3px 10px rgba(31,58,115,.15)}
.item img,.sf{width:48px;height:48px;border-radius:50%;object-fit:cover;background:#EEF1F8;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:.7rem;color:#9AA9C7}
.item b{font:500 1rem var(--head);display:block}
.item small{color:#3d5a80}
.vacio{color:#3d5a80}
</style>
</head>
<body>
<header class="topbar">
    <img src="<?php echo e(asset('imagenes/logo.png')); ?>" alt="Logo"> Panel del supervisor
    <a href="<?php echo e(route('voluntarios.index')); ?>">Volver al directorio</a>
    <a href="<?php echo e(route('admin.dashboard')); ?>">Panel administrativo</a>
</header>
<div class="franja"></div>

<main>
    <?php if(session('success')): ?>
        <div style="background:#d4edda;color:#155724;padding:10px 14px;border-radius:8px;margin-bottom:16px;">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <h1>Disponibilidad de voluntarios</h1>

    <?php $__currentLoopData = [['Disponibles', $disponibles, 'ok'], ['No disponibles', $noDisponibles, 'no']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$titulo, $lista, $clase]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <section class="<?php echo e($clase); ?>">
            <h2><?php echo e($titulo); ?> <span class="cont"><?php echo e($lista->count()); ?></span></h2>
            <div class="lista">
                <?php $__empty_1 = true; $__currentLoopData = $lista; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <a class="item" href="<?php echo e(route('admin.personal.show', $v->id)); ?>">
                        <?php if($v->foto): ?>
                            <img src="<?php echo e(filter_var($v->foto, FILTER_VALIDATE_URL) ? $v->foto : asset('storage/' . $v->foto)); ?>" alt="">
                        <?php else: ?>
                            <div class="sf">Sin foto</div>
                        <?php endif; ?>
                        <div>
                            <b><?php echo e(trim($v->nombre . ' ' . $v->apellido)); ?></b>
                            <small><?php echo e($v->area->nombre ?? 'Sin área'); ?> · <?php echo e($v->telefono ?? 'Sin teléfono'); ?></small>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="vacio">No hay voluntarios en esta lista.</p>
                <?php endif; ?>
            </div>
        </section>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</main>
</body>
</html>
<?php /**PATH C:\laragon\www\Ara_Macao\resources\views/admin/personal.blade.php ENDPATH**/ ?>