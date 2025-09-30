<div class="card" style="max-width: 600px; margin: 0 auto;">
    <h3><i class="fas fa-user-plus"></i> Registrar Nuevo Usuario</h3>
    
    <?php if(isset($data['error'])): ?>
        <div class="error"><?= htmlspecialchars($data['error']) ?></div>
    <?php endif; ?>
    
    <form method="post" action="<?= BASE_URL ?>/usuario/register">
        <div class="form-group">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" placeholder="Nombre del usuario" value="<?= htmlspecialchars($data['nombre'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="apellido">Apellido</label>
            <input type="text" id="apellido" name="apellido" placeholder="Apellido del usuario" value="<?= htmlspecialchars($data['apellido'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="telefono">Teléfono</label>
            <input type="tel" id="telefono" name="telefono" placeholder="Número de teléfono" value="<?= htmlspecialchars($data['telefono'] ?? '') ?>" required>
        </div>
        
        <div class="form-group">
            <label for="email">Correo Electrónico</label>
            <input type="email" id="email" name="email" placeholder="ejemplo@correo.com" value="<?= htmlspecialchars($data['email'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" placeholder="Crea una contraseña segura" required>
        </div>

        <!-- El rol se asigna automáticamente en el controlador, pero si quisieras cambiarlo desde aquí, necesitarías un campo select. -->
        
        <button type="submit" class="btn" style="width: 100%;">
            <i class="fas fa-plus-circle"></i> Registrar Usuario
        </button>
    </form>
    
    <div style="text-align: center; margin-top: 20px;">
        <a href="<?= BASE_URL ?>/usuario/index" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver a Usuarios
        </a>
    </div>
</div>