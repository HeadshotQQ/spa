<div class="login-container">
    <div class="login-card fade-in-up">
        <div style="text-align: center; margin-bottom: 2rem;">
            <!-- Logo de la empresa -->
            <img src="<?= BASE_URL ?>/assets/img/logo.png" alt="Spa Beauty Logo" style="max-width: 250px; height: auto; margin-bottom: 1rem;">
            <p class="luxury-quote" style="margin: 0;">
                Bienvenido a tu experiencia de bienestar
            </p>
        </div>

        <?php if(isset($data['error'])): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-triangle"></i>
                <?= $data['error'] ?>
            </div>
        <?php endif; ?>

        <?php if(isset($data['success'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?= $data['success'] ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= BASE_URL ?>/home/login">
            <div class="form-group">
                <input type="email" name="email" placeholder="Correo electrónico" required>
            </div>

            <div class="form-group">
                <input type="password" name="password" placeholder="Contraseña" required>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-sign-in-alt"></i> Acceder al SPA
            </button>
        </form>

        <div style="text-align: center; margin-top: 2rem;">
            <a href="<?= BASE_URL ?>/usuario/register" class="btn btn-outline">
                <i class="fas fa-user-plus"></i> Crear Nueva Cuenta
            </a>
        </div>
    </div>
</div>