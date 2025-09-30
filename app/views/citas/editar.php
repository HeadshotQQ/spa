<?php require_once '../app/views/layouts/header.php'; ?>

<div class="container mt-4">
    <h2>Editar Cita</h2>

    <form action="<?php echo BASE_URL; ?>/citas/update" method="POST">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($data['cita']->CIT_ID); ?>">

        <div class="form-group">
            <label for="nombre">Nombre de la Cita:</label>
            <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($data['cita']->CIT_NOMBRE); ?>" required>
        </div>

        <div class="form-group">
            <label for="id_servicio">Servicio:</label>
            <select class="form-control" id="id_servicio" name="id_servicio" required>
                <?php foreach ($data['servicios'] as $servicio): ?>
                    <option value="<?php echo $servicio->SER_ID; ?>" <?php echo ($servicio->SER_ID == $data['cita']->CIT_ID_SERVICIO) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($servicio->SER_TIPO_SERVICIO); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="id_usuario">Cliente:</label>
            <select class="form-control" id="id_usuario" name="id_usuario" required>
                <?php foreach ($data['usuarios'] as $usuario): ?>
                    <option value="<?php echo $usuario->USU_ID; ?>" <?php echo ($usuario->USU_ID == $data['cita']->CIT_USU_ID) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($usuario->USU_NOMBRE); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Actualizar Cita</button>
        <a href="<?php echo BASE_URL; ?>/citas/index" class="btn btn-secondary mt-3">Cancelar</a>
    </form>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>