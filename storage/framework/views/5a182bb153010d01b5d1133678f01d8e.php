<!-- [BLOQUE] Barra de Navegación Principal -->
<nav class="navbar sticky-top navbar-expand-lg p-1" style="background: var(--brand-2);"
    aria-label="Navegación principal">
    <!-- WCAG 1.3.1: Uso de landmark 'nav' para navegación -->
    <div class="container-fluid d-flex justify-content-between">
        
        <!-- [SECCION] Controles Izquierdos (Regresar / Accesibilidad) -->
        <div class="navbar-brand m-0">
            <!-- WCAG 2.4.4: Propósito del enlace identificado -->
            <a href="<?php echo e(route('home')); ?>" class="btn btn-outline-dark" aria-label="Regresar al inicio" title = "Regresar al inicio">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
            </a>

            <!-- WCAG 4.1.2: Nombre, Función y Valor (Offcanvas Control) -->
            <button class="btn btn-primary" type="button" id="btn-accesibilidad" data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasScrolling" aria-controls="offcanvasScrolling" aria-label="Accesibilidad" title = "Barra de Accesibilidad">
                <i class="bi bi-universal-access" aria-hidden="true"></i>
            </button>
        </div>

        <!-- [SECCION] Controles Derechos (Acciones de Usuario / Carrito) -->
        <div class="d-flex align-items-center gap-2">
            <!-- WCAG 2.4.7: Foco visible asegurado por clases de Bootstrap -->
            <a href="<?php echo e(route('productos.index')); ?>" class="btn btn-outline-dark fw-semibold" title = "Ir a productos">
                Iniciar a comprar
            </a>

            <!-- WCAG 4.1.2: Botón de carrito con etiqueta accesible y estado dinámico -->
            <button class="btn btn-primary position-relative" type="button" data-bs-toggle="modal"
                data-bs-target="#modalCarrito" aria-label="Ver carrito de compras" title = "Ver carrito de compras">
                <i class="bi bi-cart" aria-hidden="true"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                    id="carrito-badge" style="display: none;">0</span>
            </button>

            <?php if(session()->has('usuario_id')): ?>
                <!-- [ESTADO] Usuario Autenticado -->
                <button class="btn btn-primary" type="button" id="btn-perfil" aria-label="Gestionar perfil de usuario" title = "Gestionar perfil de usuario">
                   <span aria-hidden="true">Hola, <?php echo e(session('usuario_id')); ?></span> <i class="bi bi-person-circle" aria-hidden="true"></i>
                </button>

                <form action="<?php echo e(route('logout')); ?>" method="POST" class="d-inline">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-outline-danger btn-sm" aria-label="Cerrar sesión actual" title = "Cerrar sesión">
                        <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                    </button>
                </form>
            <?php else: ?>
                <!-- [ESTADO] Usuario Invitado -->
                <a href="<?php echo e(route('login')); ?>" class="btn btn-primary" aria-label="Iniciar sesión para acceder a más funciones" title="Iniciar sesión">
                    Invitado <i class="bi bi-person-circle" aria-hidden="true"></i>
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>


<?php if(session()->has('usuario_id')): ?>
    <!-- WCAG 2.1.2: Trampa de teclado manejada por Bootstrap Modal -->
    <div class="modal fade" id="modalPerfil" tabindex="-1" aria-labelledby="modalPerfilLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title" id="modalPerfilLabel">Mi Perfil</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar modal de perfil"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="perfil-nombre" class="form-label small">
                            Nombre de usuario
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="perfil-nombre"
                            readonly
                        >

                        <small class="text-muted">
                            El nombre de usuario no se puede modificar
                        </small>
                    </div>


                    <div class="mb-3">
                        <label for="perfil-correo" class="form-label small">
                            Correo electrónico
                        </label>

                        <input
                            type="email"
                            class="form-control"
                            id="perfil-correo"
                            placeholder="tucorreo@ejemplo.com"
                            aria-describedby="perfil-error-correo"
                        >

                        <div
                            id="perfil-error-correo"
                            class="text-danger small mt-1"
                            style="display:none;"
                        ></div>
                    </div>

                    <div class="mb-3">
                        <label for="perfil-telefono" class="form-label small">
                            Teléfono (opcional)
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="perfil-telefono"
                            placeholder="Ej: 0999999999"
                            aria-describedby="perfil-error-telefono"
                        >

                        <div
                            id="perfil-error-telefono"
                            class="text-danger small mt-1"
                            style="display:none;"
                        ></div>
                    </div>


                    <div id="perfil-error" class="text-danger small mt-2" style="display:none;"></div>
                </div>
                <div class="modal-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-danger btn-sm" id="btn-eliminar-cuenta" aria-label="Eliminar cuenta permanentemente">
                        <i class="bi bi-trash" aria-hidden="true"></i> Eliminar cuenta
                    </button>
                    <div>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary" id="btn-guardar-perfil">Guardar cambios</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php $__env->startPush('scripts'); ?>
        <script>
            $(document).ready(function () {
                /**
                 * Inicializa configuración AJAX con CSRF
                 * Fundamental para seguridad y validación de peticiones
                 */
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                const modalPerfil = new bootstrap.Modal(document.getElementById('modalPerfil'));

                /**
                 * Función: Cargar y mostrar datos del perfil
                 * Obtiene info vía AJAX y maneja errores de red o servidor
                 */
                $('#btn-perfil').on('click', function (e) {
                    e.preventDefault();

                    $.get('<?php echo e(route("perfil.datos")); ?>', function (data) {
                        $('#perfil-nombre').val(data.nombre);       // readonly
                        $('#perfil-correo').val(data.correo);       // editable
                        $('#perfil-telefono').val(data.telefono || ''); // editable

                        $('#perfil-error').hide().text('');
                        $('#perfil-error-correo').hide().text('');
                        $('#perfil-error-telefono').hide().text('');

                        modalPerfil.show();
                    }).fail(function () {
                        $('#perfil-error').text('No se pudieron cargar los datos del perfil.').show();
                    });

                });

                /**
                 * Función: Guardar cambios de perfil
                 * Valida longitud mínima (WCAG 3.3.3: Sugerencia ante errores) y envía datos
                 */
                $('#btn-guardar-perfil').on('click', function () {
                    const nuevoCorreo = $('#perfil-correo').val().trim();
                    const nuevoTelefono = $('#perfil-telefono').val().trim();

                    $('#perfil-error').hide().text('');
                    $('#perfil-error-correo').hide().text('');
                    $('#perfil-error-telefono').hide().text('');

                    if (!nuevoCorreo.includes('@') || nuevoCorreo.length < 6) {
                        $('#perfil-error-correo').text('Ingresa un correo válido.').show();
                        return;
                    }

                    // Teléfono opcional: si se llena, validamos dígitos (7 a 15)
                    if (nuevoTelefono.length > 0 && !/^\d{7,15}$/.test(nuevoTelefono)) {
                        $('#perfil-error-telefono').text('El teléfono debe tener entre 7 y 15 dígitos.').show();
                        return;
                    }

                    $.post('<?php echo e(route("perfil.actualizar")); ?>', {
                        correo: nuevoCorreo,
                        telefono: nuevoTelefono
                    }, function (response) {
                        if (response.success) {
                            alert('Perfil actualizado correctamente');
                            location.reload();
                        } else {
                            $('#perfil-error').text(response.message || 'No se pudo actualizar el perfil.').show();
                        }
                    }).fail(function (xhr) {
                        console.log('STATUS:', xhr.status);
                        console.log('RESPONSE:', xhr.responseText);

                        let msg = 'Error al actualizar el perfil.';

                        // Si viene JSON con message
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        } 
                        // Si no, intenta sacar texto plano (útil para 419/500 HTML)
                        else if (xhr.responseText) {
                            msg = xhr.responseText.substring(0, 200);
                        }

                        $('#perfil-error').text(msg).show();
                    });
                });

                /**
                 * Función: Eliminar cuenta de usuario
                 * WCAG 3.3.4: Prevención de errores (Confirmación requerida)
                 */
                $('#btn-eliminar-cuenta').on('click', function () {
                    // Confirmación nativa accesible
                    if (!confirm('¿Estás seguro de que deseas eliminar tu cuenta?\n\nEsta acción no se puede deshacer.')) {
                        return;
                    }

                    $.get('<?php echo e(route("perfil.verificar.pedidos")); ?>', function (response) {
                        if (response.tienePedidos) {
                            alert('No se puede eliminar la cuenta porque ya has realizado pedidos.\n\nTus datos están asociados a transacciones.');
                            return;
                        }

                        $.ajax({
                            url: '<?php echo e(route("perfil.eliminar.cuenta")); ?>',
                            type: 'DELETE',
                            success: function (response) {
                                if (response.success) {
                                    alert(response.mensaje);
                                    window.location.href = '<?php echo e(route("home")); ?>';
                                } else {
                                    alert(response.mensaje);
                                }
                            },
                            error: function () {
                                alert('Ya haz hecho pedidos, no se puede eliminar la cuenta, la cuentá será eliminada automaticamente en 5 años cuando las facturas sean pasadas al histórico por y no sean necesarias por la ley');
                            }
                        });
                    }).fail(function () {
                        alert('Error al verificar pedidos');
                    });
                });
            });
        </script>
    <?php $__env->stopPush(); ?>
<?php endif; ?>

<!-- [BLOQUE] Modal del Carrito de Compras -->
<div class="modal fade" id="modalCarrito" tabindex="-1" aria-labelledby="modalCarritoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <!-- WCAG 2.4.6: Encabezados y etiquetas (Título descriptivo del modal) -->
                <h2 class="modal-title" id="modalCarritoLabel">
                    <i class="bi bi-cart" aria-hidden="true"></i> Mi Carrito
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar carrito" title="Cerrar pestaña"></button>
            </div>
            <div class="modal-body">
                <!-- Región dinámica para lectores de pantalla -->
                <div id="carrito-items" role="region" aria-live="polite" aria-label="Elementos del carrito">
                    <!-- Los items se renderizan dinámicamente con JavaScript -->
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <div>
                    <!-- WCAG 1.3.1: Relación visual y semántica -->
                    <h2 class="mb-0">Total: <span class="text-primary">$<span id="carrito-total">0.00</span></span></h2>
                </div>
                <div>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                    title="Cerrar pestaña y seguir comprando">Seguir comprando</button>
                    <a href="<?php echo e(route('checkout.index')); ?>" class="btn btn-success" id="btn-finalizar-compra" aria-label="Ir a finalizar compra"
                    title="Finalizar la compra">
                        <i class="bi bi-check-circle" aria-hidden="true"></i> Finalizar compra
                    </a>
                </div>
            </div>
        </div>
    </div>
</div><?php /**PATH C:\Users\israe\Desktop\BruleeFinalAhoraSi\BruleeFinalCasi\appWebBrulee\resources\views/partials/navbar.blade.php ENDPATH**/ ?>