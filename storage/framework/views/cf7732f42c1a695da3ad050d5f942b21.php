<!doctype html>
<html lang="es">
<!-- WCAG 3.1.1: Idioma de la página definido programáticamente -->

<head>
    <meta charset="utf-8">
    <!-- WCAG 1.4.10: Reflow - El contenido se adapta al ancho del dispositivo sin perdida -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="is-auth" content="<?php echo e(session()->has('usuario_id') ? '1' : '0'); ?>">

    <title><?php echo $__env->yieldContent('title', 'Brúlée Catering & Event Design'); ?></title>

    <!-- [RECURSOS] Fuentes y Estilos -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Quicksand:wght@400;600;700&display=swap"
        rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <!-- Estilos personalizados -->
    <link rel="stylesheet" href="<?php echo e(asset('css/estilos.css')); ?>">

    <?php echo $__env->yieldPushContent('styles'); ?>

</head>

<body>

    <div class="contenedor">
        <!-- [BLOQUE] Cabecera -->
        <div id="Cabecera" class="Pagina">
            <!-- WCAG 1.1.1: Texto alternativo para contenido no textual (Logo) -->
            <img id="Cabecera-logo" src="https://res.cloudinary.com/dzxkufyfp/image/upload/v1769308285/logo-removebg-preview_fhv3e3.png" alt="Logo brûlée">
            <?php echo $__env->yieldContent('cabecera-text'); ?>
        </div>

        <!-- [BLOQUE] Barra de Navegación -->
        <?php echo $__env->make('partials.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <!-- [BLOQUE] Contenido Principal -->
        <!-- WCAG 2.4.1: Bypass Blocks - Elemento main para navegar directo al contenido -->
        <main>
            <?php echo $__env->yieldContent('content'); ?>
        </main>

        <!-- [BLOQUE] Pie de Página -->
        <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>

    <!-- [MODULO] Panel de Accesibilidad -->
    <?php echo $__env->make('partials.offcanvas-accesibilidad', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- [SCRIPTS] Librerías y Lógica Frontend -->
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script de accesibilidad -->
    <script src="<?php echo e(asset('js/accesibilidad.js')); ?>"></script>

    <!-- Script del carrito de compras -->
    <script src="<?php echo e(asset('js/carrito.js')); ?>?v=2"></script>


    <?php echo $__env->yieldPushContent('scripts'); ?>

    <script>
        /**
         * Lógica de inicialización global
         */

        // Configurar AJAX con CSRF token
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Inicializar controlador de accesibilidad (Tamano de fuente, contraste, etc)
        document.addEventListener("DOMContentLoaded", () => {
            new controlarAccesibilidad();
        });
    </script>

    <script>
        /**
         * Lógica de inicialización global
         */
        $(document).ready(function () {
            // Configurar AJAX con CSRF token
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // 1. Inicializar controlador de accesibilidad (clase externa)
            new controlarAccesibilidad();

            // 2. Configurar Navegación de Teclado (Trampa de Foco)
            function configurarNavegacionTeclado() {
                const offcanvas = document.getElementById('offcanvasScrolling');
                const btnAccesibilidad = document.getElementById('btn-accesibilidad');
                const primerBtn = document.getElementById('btn-contraste');
                const ultimoBtn = document.getElementById('btn-restablecer');

                if (!offcanvas || !btnAccesibilidad) return;

                // Al abrir: mover foco al primer control (ojo/contraste)
                offcanvas.addEventListener('shown.bs.offcanvas', () => {
                    primerBtn?.focus();
                });

                // Al cerrar: devolver foco al botón de la navbar que lo abrió
                offcanvas.addEventListener('hidden.bs.offcanvas', () => {
                    btnAccesibilidad.focus();
                });

                // Si presiona Shift + Tab en el primer botón -> Cerrar panel
                primerBtn?.addEventListener('keydown', (e) => {
                    if (e.key === 'Tab' && e.shiftKey) {
                        e.preventDefault();
                        bootstrap.Offcanvas.getInstance(offcanvas)?.hide();
                    }
                });

                // Si presiona Tab en el último botón (Reset) -> Cerrar panel
                ultimoBtn?.addEventListener('keydown', (e) => {
                    if (e.key === 'Tab' && !e.shiftKey) {
                        e.preventDefault();
                        bootstrap.Offcanvas.getInstance(offcanvas)?.hide();
                    }
                });
            }

            // Ejecutar la configuración
            configurarNavegacionTeclado();
        });
    </script>
</body>

</html><?php /**PATH C:\Users\israe\Desktop\BruleeFinalAhoraSi\BruleeFinalCasi\appWebBrulee\resources\views/layouts/app.blade.php ENDPATH**/ ?>