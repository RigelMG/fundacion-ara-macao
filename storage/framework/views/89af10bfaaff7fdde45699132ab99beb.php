<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Voluntario | <?php echo e($voluntario->nombre); ?></title>
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600&family=Crimson+Pro:wght@400;600&display=swap" rel="stylesheet">
<style>
:root{--navy:#1F3A73;--red:#D93A1D;--yel:#F7B52C;--paper:#EFEEEE;--line:#CFCFD6;--head:'Fredoka','Trebuchet MS',sans-serif;--body:'Crimson Pro',Georgia,serif}
*{box-sizing:border-box}
body{margin:0;background:var(--paper);font:400 1.1rem/1.4 var(--body);color:#1a1a1a;display:flex;flex-direction:column;align-items:center;padding:32px 16px}
.carnet{width:100%;max-width:340px;background:#fff;border-radius:18px;overflow:hidden;box-shadow:0 8px 24px rgba(31,58,115,.25);border:1px solid var(--line)}
.top{background:var(--navy);color:#fff;text-align:center;padding:14px 10px 40px;font:500 1.05rem var(--head)}
.top img{height:42px;display:block;margin:0 auto 4px}
.franja{height:5px;background:linear-gradient(90deg,var(--navy) 33%,var(--red) 33% 66%,var(--yel) 66%)}
.foto{width:130px;height:130px;border-radius:50%;border:5px solid #fff;margin:-30px auto 0;background:#EEF1F8;overflow:hidden;display:flex;align-items:center;justify-content:center;color:#9AA9C7;position:relative}
.foto img{width:100%;height:100%;object-fit:cover}
.datos{padding:14px 22px 20px;text-align:center}
.datos h1{font:600 1.5rem/1.1 var(--head);color:var(--navy);margin:8px 0 4px}
.area{display:inline-block;background:var(--yel);font:500 .9rem var(--head);padding:3px 14px;border-radius:20px}
dl{margin:16px 0 0;text-align:left;font-size:1rem}
dl div{display:flex;justify-content:space-between;gap:10px;border-top:1px solid var(--line);padding:7px 0}
dt{font:500 .9rem var(--head);color:#3d5a80}
dd{margin:0;font-weight:600;text-align:right}
.estado{margin-top:14px;font:500 .95rem var(--head);padding:6px;border-radius:9px}
.estado.si{background:#e6f4ea;color:#1e6b34}.estado.no{background:#fdecea;color:#8a2412}
.acciones{display:flex;gap:10px;margin-top:22px;flex-wrap:wrap;justify-content:center}
.btn{display:inline-block;border:0;background:var(--navy);color:#fff;font:500 1rem var(--head);border-radius:9px;padding:9px 18px;cursor:pointer;text-decoration:none}
.btn.ghost{background:none;color:#1a1a1a;box-shadow:0 0 0 1.5px var(--line) inset}
@media print{.acciones{display:none}body{background:#fff}}
</style>
</head>
<body>
<div class="carnet">
    <div class="top">
        <img src="<?php echo e(asset('imagenes/logo.png')); ?>" alt="Logo Ara Macao">
        Fundación Ara Macao · Voluntario
    </div>
    <div class="franja"></div>

    <div class="foto">
        <?php if($voluntario->foto): ?>
            <img src="<?php echo e(filter_var($voluntario->foto, FILTER_VALIDATE_URL) ? $voluntario->foto : asset('storage/' . $voluntario->foto)); ?>" alt="<?php echo e($voluntario->nombre); ?>">
        <?php else: ?>
            Sin foto
        <?php endif; ?>
    </div>

    <div class="datos">
        <h1><?php echo e(trim($voluntario->nombre . ' ' . $voluntario->apellido)); ?></h1>
        <span class="area"><?php echo e($voluntario->area->nombre ?? 'Sin área'); ?></span>

        <?php if($voluntario->descripcion): ?>
            <p style="margin:10px 0 0;color:#3d5a80"><?php echo e($voluntario->descripcion); ?></p>
        <?php endif; ?>

        <?php $niveles = [1 => 'Sin experiencia', 2 => 'Básica', 3 => 'Intermedia', 4 => 'Avanzada', 5 => 'Experta']; ?>
        <dl>
            <div><dt>ID</dt><dd>AM-<?php echo e(str_pad($voluntario->id, 4, '0', STR_PAD_LEFT)); ?></dd></div>
            <div><dt>Teléfono</dt><dd><?php echo e($voluntario->telefono ?? 'No registrado'); ?></dd></div>
            <div><dt>Experiencia</dt><dd><?php echo e($niveles[$voluntario->experiencia] ?? 'No registrada'); ?> (<?php echo e($voluntario->experiencia ?? 0); ?>/5)</dd></div>
        </dl>

        <div class="estado <?php echo e($voluntario->disponible ? 'si' : 'no'); ?>">
            <?php echo e($voluntario->disponible ? 'Disponible' : 'No disponible'); ?>

        </div>
    </div>
    <div class="franja"></div>
</div>

<div class="acciones">
    <a class="btn ghost" href="<?php echo e(route('admin.personal')); ?>">Volver</a>
    <a class="btn" href="<?php echo e(route('voluntarios.edit', $voluntario->id)); ?>">Editar</a>
    <button class="btn ghost" onclick="window.print()">Imprimir</button>
</div>
</body>
</html>
<?php /**PATH C:\laragon\www\Ara_Macao\resources\views/admin/voluntarios_disponibilidad_detalle.blade.php ENDPATH**/ ?>