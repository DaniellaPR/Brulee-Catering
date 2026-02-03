<?php $__env->startSection('title', 'Brúlée — Registro'); ?>

<?php $__env->startSection('content'); ?>
    <h1 class="Texto-cabecera m-3">Registrarse</h1>
    <main class="container-fluid login-page">
        <div class="row w-100 justify-content-center g-4">

            <section class="col-lg-6 d-flex justify-content-center align-items-center gap-4 decor-col">
                <div class="d-flex flex-column gap-4">
                    <img src="https://res.cloudinary.com/dzxkufyfp/image/upload/v1768772858/pastel-kit-kat_p7dzsz.jpg" alt="Postre Pastel Kit Kat"
                        class="img-fluid rounded shadow-sm">
                    <img src="https://res.cloudinary.com/dzxkufyfp/image/upload/v1768772852/elliot_kfiyyh.jpg" alt="Postre Elliot"
                        class="img-fluid rounded shadow-sm">
                </div>
                <img src="https://res.cloudinary.com/dzxkufyfp/image/upload/v1768772853/caja-de-9-fresas_pssgry.jpg" alt="Postre Caja de 9 Fresas"
                    class="img-fluid rounded shadow-sm">
            </section>

            <div class="col-lg-4 col-md-8">
                <div class="login-card p-4">
                    <div class="text-center mb-4">
                        <h2>Crear cuenta</h2>
                        <div class="circle-icon">★</div>
                        <p class="small mb-0">
                            Crea tu cuenta para reservar tus catering y hacer tus pedidos.
                        </p>
                    </div>

                    <?php if($errors->any()): ?>
                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form id="formRegistro" action="<?php echo e(route('registro.post')); ?>" method="POST" class="mb-4">
                        <?php echo csrf_field(); ?>

                        <div class="mb-3">
                            <label class="form-label small" for="nombre">Nombre</label>
                            <input id="nombre" name="nombre" type="text" class="form-control" placeholder="Tu nombre"
                                value="<?php echo e(old('nombre')); ?>" required minlength="3">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small" for="cedula">Cédula</label>
                            <input id="cedula" name="cedula" type="text" class="form-control"
                                placeholder="10 dígitos" value="<?php echo e(old('cedula')); ?>"
                                inputmode="numeric" pattern="[0-9]*" maxlength="10" required minlength="10">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small" for="correo">Correo</label>
                            <input id="correo" name="correo" type="email" class="form-control"
                                placeholder="ejemplo@gmail.com" value="<?php echo e(old('correo')); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small" for="contrasena">Contraseña</label>
                            <input id="contrasena" name="contrasena" type="password" class="form-control" placeholder="******"
                                required minlength="6">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small" for="contrasena_confirmation">Confirmar contraseña</label>
                            <input id="contrasena_confirmation" name="contrasena_confirmation" type="password" class="form-control"
                                placeholder="Repite la contraseña" required minlength="6">
                        </div>

                        <div class="text-end row mt-3">
                            <button id="btnRegistro" type="submit" class="btn btn-primary">
                                Registrarme
                            </button>
                        </div>
                    </form>

                    <div class="text-center mb-3 small">
                        ¿Ya tienes cuenta?
                        <a href="<?php echo e(route('login')); ?>" class="fw-semibold colorB">Inicia sesión</a>
                    </div>
                </div>
            </div>
        </div>
    </main>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('formRegistro');
        const btn = document.getElementById('btnRegistro');

        if (form && btn) {
            form.addEventListener('submit', function(e) {
                // Si el formulario es válido (HTML5 validation), procedemos a mostrar loading
                if (form.checkValidity()) {
                    // Esperar un micro tick para permitir que el browser envíe el submit natural si no hay preventDefault
                    // Pero aquí no hacemos preventDefault, así que el form se enviará.
                    // Solo cambiamos el estado visual inmediatamente.
                    
                    btn.disabled = true;
                    const originalText = btn.innerText;
                    btn.innerHTML = `
                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                        Procesando...
                    `;
                }
            });
        }
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\israe\Desktop\BruleeFinalAhoraSi\BruleeFinalCasi\appWebBrulee\resources\views/auth/registro.blade.php ENDPATH**/ ?>