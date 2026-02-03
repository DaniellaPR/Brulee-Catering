<!-- [BLOQUE] Panel de Herramientas de Accesibilidad -->
<!-- WCAG 2.5: Modalidades de Entrada - Botones grandes y accesibles -->
<div class="offcanvas Pagina" tabindex="-1" data-bs-scroll="true" data-bs-backdrop="false" id="offcanvasScrolling"
    aria-label="Opciones de accesibilidad">
    <div class="offcanvas-body text-center">
        <!-- WCAG 1.4.3: Contraste Mínimo (Herramienta para mejorar contraste) -->
        <button type="button" id="btn-contraste" class="btn btn-outline-dark"
            aria-label="Cambiar a modo alto contraste" title="Cambiar a modo alto contraste">
            <i class="bi bi-eye" aria-hidden="true"></i>
        </button>

        <!-- WCAG 1.1: Alternativas textuales (Opción para ocultar imágenes decorativas) -->
        <button type="button" id="btn-quitar-imagenes" class="btn btn-outline-dark"
            aria-label="Ocultar o mostrar imágenes" title="Quitar/Mostrar imagenes">
            <i class="bi bi-image-alt" aria-hidden="true"></i>
        </button>

        <!-- WCAG 1.4.4: Cambio de tamaño de texto (Hasta 200%) -->
        <button type="button" id="btn-aumentar" class="btn btn-outline-dark" aria-label="Aumentar tamaño de texto" title="Aumentar tamaño">
            <i class="bi bi-zoom-in" aria-hidden="true"></i>
        </button>

        <button type="button" id="btn-disminuir" class="btn btn-outline-dark" aria-label="Disminuir tamaño de texto" title="Disminuir tamaño">
            <i class="bi bi-zoom-out" aria-hidden="true"></i>
        </button>

        <!-- Nielsen Heuristic: Control y libertad del usuario (Reset) -->
        <button type="button" id="btn-restablecer" class="btn btn-danger"
            aria-label="Restablecer configuración predeterminada" title="Restablecer">
            <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
        </button>
    </div>
</div><?php /**PATH C:\Users\israe\Desktop\BruleeFinalAhoraSi\BruleeFinalCasi\appWebBrulee\resources\views/partials/offcanvas-accesibilidad.blade.php ENDPATH**/ ?>