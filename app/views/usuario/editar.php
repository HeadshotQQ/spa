<?php require_once '../app/views/layouts/header.php'; ?>

<div class="container mt-4">
    <h2>Editar Usuario</h2>

    <?php if (isset($data->error)): ?>
        <div class="alert alert-danger"><?php echo $data->error; ?></div>
    <?php endif; ?>

    <form action="<?php echo BASE_URL; ?>/usuario/update" method="POST">
        <!-- Campo oculto para enviar el ID del usuario -->
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($data->USU_ID); ?>">

        <div class="form-group">
            <label for="nombre">Nombre:</label>
            <!-- Sintaxis de Objeto: Se usa -> en lugar de [] -->
            <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($data->USU_NOMBRE); ?>" required>
        </div>

        <div class="form-group">
            <label for="apellido">Apellido:</label>
            <input type="text" class="form-control" id="apellido" name="apellido" value="<?php echo htmlspecialchars($data->USU_APELLIDO); ?>" required>
        </div>

        <div class="form-group">
            <label for="email">Correo Electrónico:</label>
            <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($data->USU_CORREO_ELECTRONICO); ?>" required>
        </div>

        <div class="form-group">
            <label for="telefono">Teléfono:</label>
            <input type="text" class="form-control" id="telefono" name="telefono" value="<?php echo htmlspecialchars($data->USU_TELEFONO); ?>">
        </div>

        <div class="form-group">
            <label for="rol">Rol:</label>
            <select class="form-control" id="rol" name="rol">
                <option value="usuario" <?php echo ($data->USU_ROL == 'usuario') ? 'selected' : ''; ?>>Usuario</option>
                <option value="admin" <?php echo ($data->USU_ROL == 'admin') ? 'selected' : ''; ?>>Administrador</option>
                <option value="empleado" <?php echo ($data->USU_ROL == 'empleado') ? 'selected' : ''; ?>>Empleado</option>
            </select>
        </div>

        <div class="form-group">
            <label for="password">Nueva Contraseña:</label>
            <input type="password" class="form-control" id="password" name="password">
            <small class="form-text text-muted">Dejar en blanco para no cambiar la contraseña.</small>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Actualizar Usuario</button>
        <a href="<?php echo BASE_URL; ?>/usuario/index" class="btn btn-secondary mt-3">Cancelar</a>
    </form>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>