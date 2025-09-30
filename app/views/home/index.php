<?php if (isset($_SESSION['usuario_logueado']) && is_array($_SESSION['usuario_logueado'])): ?>
    <?php $usuario = $_SESSION['usuario_logueado']; ?>
    <h1>Bienvenido, <?= htmlspecialchars($usuario['nombre'], ENT_QUOTES, 'UTF-8') ?></h1>
    <p>Email: <?= htmlspecialchars($usuario['email'], ENT_QUOTES, 'UTF-8') ?></p>
    <p>Rol: <?= htmlspecialchars($usuario['rol'], ENT_QUOTES, 'UTF-8') ?></p>
    
    <?php // Opcional: Mostrar el enlace de administrar solo si el rol es 'admin' ?>
    <?php if (isset($usuario['rol']) && $usuario['rol'] === 'admin'): ?>
        <a href="<?= BASE_URL ?>/usuario/index">Administrar usuarios</a> | 
    <?php endif; ?>

    <a href="<?= BASE_URL ?>/home/logout">Cerrar sesión</a>
<?php else: ?>
    <h1>Bienvenido a nuestro SPA</h1>
    <p>Por favor, inicia sesión o crea una cuenta para disfrutar de nuestros servicios.</p>
    <a href="<?= BASE_URL ?>/home/login">Iniciar sesión</a> | <a href="<?= BASE_URL ?>/usuario/register">Crear Nueva Cuenta</a>
<?php endif; ?>
