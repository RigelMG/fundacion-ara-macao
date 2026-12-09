<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fundación Ara Macao</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600&family=Crimson+Pro:wght@400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --azul: #1F3A73;
            --rojo: #D93A1D;
            --amarillo: #F7B52C;
            --blanco: #FFFFFF;
            --texto: #171717;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            padding: 20px;
            background: #EFEEEE;
            color: var(--texto);
            font-family: 'Crimson Pro', Georgia, serif;
        }

        .pagina-general {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            background: var(--blanco);
        }

        .barra-superior {
            display: grid;
            grid-template-columns: 40% 40% 20%;
            min-height: 58px;
            font-family: 'Fredoka', 'Trebuchet MS', sans-serif;
        }

        .marca,
        .quienes-somos,
        .acceso-login {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 0;
            color: var(--blanco);
            text-decoration: none;
        }

        .marca {
            justify-content: flex-start;
            gap: 12px;
            padding: 8px 14px;
            background: var(--azul);
            font-size: clamp(18px, 2.2vw, 28px);
            font-weight: 500;
        }

        .marca img {
            width: 48px;
            height: 48px;
            object-fit: contain;
        }

        .quienes-somos {
            background: var(--rojo);
            font-size: clamp(17px, 2vw, 25px);
            font-weight: 600;
        }

        .acceso-login {
            background: var(--amarillo);
            padding: 8px;
        }

        .acceso-login span {
            display: inline-block;
            padding: 4px 14px;
            border: 2px solid var(--blanco);
            border-radius: 28px;
            color: var(--blanco);
            font-size: clamp(15px, 1.8vw, 22px);
            white-space: nowrap;
        }

        .portada {
            width: 100%;
            line-height: 0;
        }

        .portada img {
            display: block;
            width: 100%;
            height: auto;
        }

        .contenido {
            padding: 16px 17px 12px;
        }

        .seccion {
            margin: 0 0 14px;
        }

        .titulo-seccion {
            display: flex;
            align-items: center;
            gap: 18px;
            margin: 0 0 4px;
        }

        .titulo-seccion h2 {
            margin: 0;
            font-family: 'Fredoka', 'Trebuchet MS', sans-serif;
            font-size: 24px;
            line-height: 1.15;
            font-weight: 600;
            color: #111111;
            white-space: nowrap;
        }

        .titulo-seccion span {
            display: block;
            width: 190px;
            max-width: 35%;
            height: 5px;
            background: var(--azul);
        }

        .seccion.vision .titulo-seccion span,
        .seccion.mision .titulo-seccion span {
            background: var(--rojo);
        }

        .seccion p,
        .texto-final {
            margin: 0;
            font-family: 'Crimson Pro', Georgia, serif;
            font-size: 18px;
            line-height: 1.22;
            color: #171717;
        }

        .texto-final {
            margin-top: 30px;
        }

        .pie-pagina {
            padding: 14px 22px 18px;
            background: var(--azul);
            color: var(--blanco);
        }

        .pie-encabezado {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 8px;
        }

        .pie-encabezado h2 {
            margin: 0;
            font-family: 'Fredoka', 'Trebuchet MS', sans-serif;
            font-size: clamp(27px, 4vw, 44px);
            line-height: 1;
            font-weight: 500;
            white-space: nowrap;
        }

        .franja-pie {
            display: flex;
            flex: 1;
            height: 5px;
            min-width: 40px;
        }

        .franja-pie span:nth-child(1) {
            flex: 1;
            background: var(--blanco);
        }

        .franja-pie span:nth-child(2) {
            flex: 1;
            background: var(--rojo);
        }

        .franja-pie span:nth-child(3) {
            flex: 1;
            background: var(--amarillo);
        }

        .pie-columnas {
            display: grid;
            grid-template-columns: 24% 35% 41%;
            gap: 12px;
        }

        .pie-columna h3 {
            margin: 0 0 4px;
            font-family: 'Fredoka', 'Trebuchet MS', sans-serif;
            font-size: 27px;
            line-height: 1.1;
            font-weight: 500;
        }

        .pie-columna p,
        .pie-columna li,
        .pie-columna a {
            color: var(--blanco);
            font-family: 'Crimson Pro', Georgia, serif;
            font-size: 19px;
            line-height: 1.12;
        }

        .contacto p {
            margin: 12px 0 0;
        }

        .ubicacion p {
            margin: 0 0 10px;
        }

        .vacantes ul {
            margin: 0 0 2px;
            padding-left: 22px;
        }

        .vacantes p {
            margin: 0;
        }

        .vacantes a {
            text-decoration: none;
        }

        .vacantes a:hover {
            text-decoration: underline;
        }

        @media (max-width: 760px) {
            body {
                padding: 0;
            }

            .barra-superior {
                grid-template-columns: 1fr auto;
            }

            .marca {
                grid-column: 1 / 2;
            }

            .quienes-somos {
                display: none;
            }

            .acceso-login {
                grid-column: 2 / 3;
            }

            .contenido {
                padding: 14px;
            }

            .pie-columnas {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .pie-encabezado h2 {
                white-space: normal;
            }
        }

        @media (max-width: 420px) {
            .marca {
                gap: 7px;
                padding: 7px;
                font-size: 16px;
            }

            .marca img {
                width: 38px;
                height: 38px;
            }

            .acceso-login span {
                padding: 4px 9px;
                font-size: 14px;
            }

            .titulo-seccion h2 {
                font-size: 21px;
            }

            .seccion p,
            .texto-final {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="pagina-general">
        <header class="barra-superior">
            <a class="marca" href="<?php echo e(route('inicio.publico')); ?>">
                <span>Fundación Ara Macao</span>
                <img src="<?php echo e(asset('imagenes/logo.png')); ?>" alt="Logo Ara Macao">
            </a>
            <a class="quienes-somos" href="#historia">¿Quiénes somos?</a>
            <a class="acceso-login" href="<?php echo e(route('login')); ?>">
                <span>Iniciar Sesión</span>
            </a>
        </header>

        <main>
            <section class="portada">
                <img src="<?php echo e(asset('imagenes/imagenmacao.jpg')); ?>" alt="Voluntarios de la Fundación Ara Macao brindando apoyo a la comunidad">
            </section>

            <div class="contenido" id="historia">
                <section class="seccion historia">
                    <div class="titulo-seccion">
                        <h2>Historia</h2>
                        <span></span>
                    </div>
                    <p>La ONG Ara Macao nació en Honduras como una iniciativa de un grupo de jóvenes que buscaban ayudar a las personas y generar un cambio positivo en la sociedad mediante el voluntariado. Comenzó con pequeñas actividades de apoyo a familias de escasos recursos, jornadas solidarias y visitas a comunidades necesitadas. Gracias al compromiso de sus voluntarios y al apoyo de personas solidarias, la organización fue creciendo y extendiendo sus actividades a diferentes departamentos del país. Con el tiempo, Ara Macao se convirtió en un voluntariado de alcance nacional, promoviendo la solidaridad, la empatía y el trabajo en equipo para construir una Honduras mejor.</p>
                </section>

                <section class="seccion vision">
                    <div class="titulo-seccion">
                        <h2>Visión</h2>
                        <span></span>
                    </div>
                    <p>Ser una organización de voluntariado reconocida a nivel nacional por su compromiso con la solidaridad y el bienestar social, expandiendo nuestra ayuda a todas las comunidades de Honduras para construir un país más unido, justo y lleno de oportunidades para todos.</p>
                </section>

                <section class="seccion mision">
                    <div class="titulo-seccion">
                        <h2>Misión</h2>
                        <span></span>
                    </div>
                    <p>Brindar apoyo a las personas y comunidades hondureñas que más lo necesitan mediante actividades de voluntariado, promoviendo la solidaridad, la empatía y el trabajo en equipo para mejorar su calidad de vida y contribuir al bienestar de la sociedad.</p>
                </section>

                <p class="texto-final">La ONG Ara Macao representa el compromiso de ayudar a los demás y contribuir al bienestar de la sociedad hondureña mediante el voluntariado. A través de sus actividades solidarias, busca brindar apoyo a las personas y comunidades que más lo necesitan, promoviendo valores como la empatía, el respeto, la responsabilidad y la solidaridad. Asimismo, pretende motivar a más personas a formar parte de esta iniciativa, demostrando que cada pequeña acción puede generar un cambio positivo en la vida de los demás. Su propósito es crecer y expandirse a nivel nacional para llegar a más comunidades y ofrecer oportunidades de apoyo a quienes enfrentan diferentes dificultades. En conclusión, Ara Macao busca convertirse en una organización que inspire a los hondureños a trabajar unidos por una sociedad más humana, solidaria e inclusiva, donde el deseo de ayudar sea el motor para construir un mejor futuro para todos.</p>
            </div>
        </main>

        <footer class="pie-pagina">
            <div class="pie-encabezado">
                <h2>Fundación Ara Macao</h2>
                <div class="franja-pie"><span></span><span></span><span></span></div>
            </div>

            <div class="pie-columnas">
                <section class="pie-columna contacto">
                    <h3>Contáctenos</h3>
                    <p>+(504) 3396-1899</p>
                    <p>+(504) 2239-0045</p>
                    <p>+(504) 9878-6690</p>
                </section>

                <section class="pie-columna ubicacion">
                    <h3>Ubicación</h3>
                    <p>Comayagua, por el boulevard Los Chorritos, tres cuadras de Herco Madera</p>
                    <p>San Pedro Sula, cuatro cuadras del parque central, continuo a restaurante El estudiante</p>
                </section>

                <section class="pie-columna vacantes">
                    <h3>¿Quieres ser voluntario?</h3>
                    <p>Hay vacantes para:</p>
                    <ul>
                        <li>Primeros Auxilios</li>
                        <li>Rescate</li>
                        <li>Logística</li>
                        <li>Comunicaciones</li>
                        <li>Alimentación</li>
                    </ul>
                    <p>Y más, aplica para ser voluntario en www.AraMacaoHN.com, inicia sesión con nosotros.</p>
                    <a href="<?php echo e(route('login')); ?>">Iniciar sesión</a>
                </section>
            </div>
        </footer>
    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\Ara_Macao\resources\views/welcome.blade.php ENDPATH**/ ?>