<?php $__env->startSection('title', 'Brúlée — Finalizar Compra'); ?>

<?php $__env->startSection('cabecera-text'); ?>
    <h1 class="Texto-cabecera m-3">Finalizar Compra</h1>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header" style="background-color:#CD2D5D; color:white;">
                        <h4 class="mb-0">Datos de Facturación y Pago</h4>
                    </div>
                    <div class="card-body">
                        <?php if($errors->any()): ?>
                            <div class="alert alert-danger" role="alert">
                                <ul class="mb-0">
                                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><?php echo e($error); ?></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        <?php endif; ?>


                        <?php if(session('warning')): ?>
                            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                <?php echo e(session('warning')); ?>

                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>


                        <form action="<?php echo e(route('checkout.procesar')); ?>" method="POST" id="checkout-form">
                            <?php echo csrf_field(); ?>

                            <?php
                                // Precargas si aceptaPrevio == true
                                $nombreBD = $aceptaPrevio ? ($datosFactura->DCF_NOMBRE ?? '') : '';
                                $direccionBD = $aceptaPrevio ? ($datosFactura->DCF_DIRECCION ?? '') : '';
                                $numBD = $aceptaPrevio ? ($datosFactura->DCF_NUMERO_TARJETA ?? '') : '';
                                $mesBD = $aceptaPrevio ? ($datosFactura->DCF_MES_CADUCIDAD ?? '') : '';
                                $yearBD = $aceptaPrevio ? ($datosFactura->DCF_YEAR_CADUCIDAD ?? '') : '';
                                $cvvBD = $aceptaPrevio ? ($datosFactura->DCF_CODIGO_SEGURIDAD ?? '') : '';
                            ?>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="nombre" class="form-label">Nombre Completo</label>
                                    <input type="text" class="form-control <?php $__errorArgs = ['nombre'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                        id="nombre" name="nombre" value="<?php echo e(old('nombre', $nombreBD)); ?>" required>
                                    <?php $__errorArgs = ['nombre'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <div class="col-md-6">
                                    <label for="cedula" class="form-label">Cédula / RUC</label>
                                    <input type="text" class="form-control <?php $__errorArgs = ['cedula'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                        id="cedula" name="cedula" value="<?php echo e(old('cedula', $cliCedula ?? '')); ?>"
                                        inputmode="numeric" pattern="[0-9]*" maxlength="10" readonly>
                                    <?php $__errorArgs = ['cedula'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <div class="col-12">
                                    <label for="direccion" class="form-label">Dirección de Facturación</label>
                                    <input type="text" class="form-control <?php $__errorArgs = ['direccion'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                        id="direccion" name="direccion" value="<?php echo e(old('direccion', $direccionBD)); ?>"
                                        required>
                                    <?php $__errorArgs = ['direccion'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <hr class="my-4">

                                <h5 class="mb-3">Información de Pago</h5>

                                <div class="col-md-6">
                                    <label for="metodo_pago" class="form-label">Método de Pago</label>
                                    <select class="form-select <?php $__errorArgs = ['metodo_pago'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="metodo_pago"
                                        name="metodo_pago" required>
                                        <option value="TARJETA" selected>Tarjeta de Crédito / Débito</option>
                                    </select>
                                    <?php $__errorArgs = ['metodo_pago'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <div class="col-md-6">
                                    <label for="numero_tarjeta" class="form-label">Número de Tarjeta</label>
                                    <input type="text" class="form-control <?php $__errorArgs = ['numero_tarjeta'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                        id="numero_tarjeta" name="numero_tarjeta" maxlength="16" inputmode="numeric"
                                        pattern="[0-9]*" placeholder="0000000000000000"
                                        value="<?php echo e(old('numero_tarjeta', $numBD)); ?>">
                                    <?php $__errorArgs = ['numero_tarjeta'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                                    <?php if($aceptaPrevio): ?>
                                        <small class="text-muted">
                                            Si ya guardaste tus datos, puedes dejar estos campos vacíos para usar los guardados.
                                        </small>
                                    <?php endif; ?>
                                </div>

                                <div class="col-md-4">
                                    <label for="mes_caducidad" class="form-label">Mes Exp.</label>
                                    <input type="number" class="form-control <?php $__errorArgs = ['mes_caducidad'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                        id="mes_caducidad" name="mes_caducidad" min="1" max="12" placeholder="MM"
                                        value="<?php echo e(old('mes_caducidad', $mesBD)); ?>">
                                    <?php $__errorArgs = ['mes_caducidad'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <div class="col-md-4">
                                    <label for="year_caducidad" class="form-label">Año Exp.</label>
                                    <input type="number" class="form-control <?php $__errorArgs = ['year_caducidad'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                        id="year_caducidad" name="year_caducidad" min="<?php echo e(date('Y')); ?>" placeholder="YYYY"
                                        value="<?php echo e(old('year_caducidad', $yearBD)); ?>">
                                    <?php $__errorArgs = ['year_caducidad'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <div class="col-md-4">
                                    <label for="codigo_seguridad" class="form-label">CVV</label>
                                    <input type="text" class="form-control <?php $__errorArgs = ['codigo_seguridad'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                        id="codigo_seguridad" name="codigo_seguridad" maxlength="3" inputmode="numeric"
                                        pattern="[0-9]*" placeholder="123" value="<?php echo e(old('codigo_seguridad', $cvvBD)); ?>">
                                    <?php $__errorArgs = ['codigo_seguridad'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <div class="col-12 mt-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="acepta_terminos"
                                            name="acepta_terminos" value="S" <?php echo e($aceptaPrevio ? 'checked' : ''); ?>>
                                        <label class="form-check-label" for="acepta_terminos">
                                            <strong>Aceptar términos y condiciones:</strong>
                                            Al marcar esta casilla, autorizo a Brúlée a guardar mis datos de facturación
                                            para futuras compras.
                                            Si NO acepta, deberá ingresar los datos en cada nueva compra.
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-2 mt-5">
                                <button type="submit" class="btn btn-primary btn-lg">Pagar Ahora</button>
                                <a href="<?php echo e(route('home')); ?>" class="btn btn-outline-secondary">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-header" style="background-color:#CD2D5D; color:white;">
                        <h5 class="mb-0">Resumen del Pedido</h5>
                    </div>
                    <div class="card-body" id="checkout-summary">
                        <div class="text-center py-3">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Cargando...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        $(document).ready(function () {
            const aceptaPrevio = <?php echo !empty($aceptaPrevio) ? 'true' : 'false'; ?>;

            // Si NO aceptaPrevio (primera vez), tarjeta requerida sí o sí
            function setTarjetaRequired(req) {
                $('#numero_tarjeta,#mes_caducidad,#year_caducidad,#codigo_seguridad').prop('required', req);
            }

            if (!aceptaPrevio) {
                setTarjetaRequired(true);
            } else {
                // ya aceptó antes => puede dejar vacío y se usa lo guardado
                setTarjetaRequired(false);
            }

            // Resumen del pedido desde tu endpoint
            function cargarResumen() {
                $.get('/carrito/items', function (data) {
                    const items = (data && data.items) ? data.items : [];

                    if (items.length === 0) {
                        window.location.href = "<?php echo e(route('home')); ?>";
                        return;
                    }

                    let html = '<ul class="list-group list-group-flush mb-3">';
                    let total = 0;

                    items.forEach(item => {
                        const precio = parseFloat(item.precio) || 0;
                        const cantidad = parseInt(item.cantidad) || 0;
                        const subtotal = precio * cantidad;
                        total += subtotal;

                        html += `
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <h6 class="my-0">${item.nombre}</h6>
                                <small class="text-muted">Cant: ${cantidad}</small>
                            </div>
                            <span class="text-muted">$${subtotal.toFixed(2)}</span>
                        </li>
                    `;
                    });

                    html += `
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <strong>Total (USD)</strong>
                        <strong>$${total.toFixed(2)}</strong>
                    </li>
                </ul>`;

                    $('#checkout-summary').html(html);
                }).fail(function (xhr) {
                    if (xhr.status === 401) {
                        alert('Debes iniciar sesión para finalizar la compra.');
                        window.location.href = "<?php echo e(route('login')); ?>";
                        return;
                    }

                    $('#checkout-summary').html(`
                    <div class="alert alert-danger mb-0">
                        No se pudo cargar el resumen del pedido.
                    </div>
                `);
                });
            }

            // Solo números
            $('#cedula, #numero_tarjeta, #codigo_seguridad').on('input', function () {
                this.value = this.value.replace(/[^0-9]/g, '');
            });

            cargarResumen();
        });
    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\israe\Desktop\BruleeFinalAhoraSi\BruleeFinalCasi\appWebBrulee\resources\views/checkout/index.blade.php ENDPATH**/ ?>