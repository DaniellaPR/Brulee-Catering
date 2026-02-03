

<?php $__env->startSection('title', 'Brúlée — Nota de Venta ' . $nota->ndv_numero); ?>

<?php $__env->startSection('cabecera-text'); ?>
    <h1 class="Texto-cabecera m-3">Comprobante de Pago</h1>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container my-5">
    <div class="Pagina p-4 shadow-sm bg-white" style="border-radius: 15px;">

        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
            <div>
                <h2 class="h2 mb-0" style="color: var(--brand);">NOTA DE VENTA</h2>
                <span class="badge bg-light text-dark border">
                    No. <?php echo e($nota->ndv_numero); ?>

                </span>
            </div>
            <div class="text-end">
                <p class="mb-0 fw-bold">Fecha de Emisión</p>
                <p class="text-muted">
                    <?php echo e(\Carbon\Carbon::parse($nota->ndv_fecha_emision)->format('d/m/Y H:i')); ?>

                </p>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-6 mb-3">
                <div class="p-3 border rounded shadow-xs" style="background: #fcfcfc;">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">Datos del Cliente</h5>
                    <p class="mb-1">
                        <strong>Responsable:</strong> <?php echo e($nota->ndv_responsable); ?>

                    </p>
                    <p class="mb-1">
                        <strong>Descripción:</strong> <?php echo e($nota->ndv_descripcion ?? 'N/A'); ?>

                    </p>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="p-3 border rounded h-100" style="background: #fcfcfc;">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">Información General</h5>
                    <p class="mb-1">
                        <strong>Sucursal:</strong> <?php echo e($nota->suc_codigo); ?>

                    </p>
                    <p class="mb-1">
                        <strong>Pedido:</strong> <?php echo e($nota->pdd_codigo); ?>

                    </p>
                    <p class="mb-1">
                        <strong>Estado:</strong>
                        <span class="badge bg-success">Emitida</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="border-top pt-4 text-end">
            <p class="fs-5 mb-1">Total a pagar</p>
            <p class="fs-2 fw-bold" style="color: var(--brand);">
                $<?php echo e(number_format($nota->ndv_monto_total, 2)); ?>

            </p>
        </div>

        <div class="d-flex justify-content-center gap-3 mt-5 no-print">
            <button type="button" class="btn btn-outline-dark px-4" onclick="window.print()"
            alt="Imprimir Nota de Venta" title="Enviar a imprimir la nota de Venta">
                <i class="bi bi-printer me-2"></i> Imprimir
            </button>
            <a href="<?php echo e(route('home')); ?>" class="btn btn-primary px-4"
            alt="Regresar al Inicio" title="Volver al inicio">
                Regresar al Inicio
            </a>
        </div>

    </div>
</div>

<style>
@media print {
    .navbar, .no-print, footer, #Cabecera {
        display: none !important;
    }
    .container {
        width: 100% !important;
        max-width: none !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    .Pagina {
        box-shadow: none !important;
        border: none !important;
    }
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\israe\Desktop\BruleeFinalAhoraSi\BruleeFinalCasi\appWebBrulee\resources\views/notaventa.blade.php ENDPATH**/ ?>