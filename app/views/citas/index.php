<?php require_once '../app/views/layouts/header.php'; // Asumiendo que tienes un header ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Administrar Citas</h2>
        <a href="<?php echo BASE_URL; ?>/citas/registrar" class="btn btn-primary">Crear Nueva Cita</a>
    </div>

    <table class="table table-striped table-bordered">
        <thead class="thead-dark">
            <tr>
                <th>ID Cita</th>
                <th>Nombre Cita</th>
                <th>Tipo de Servicio</th>
                <th>Nombre del Cliente</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($data)): ?>
                <tr>
                    <td colspan="5" class="text-center">No hay citas para mostrar.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($data as $cita): ?>
                    <tr>
                        <!-- Sintaxis de Objeto: Se usa -> en lugar de [] -->
                        <td><?php echo htmlspecialchars($cita->CIT_ID); ?></td>
                        <td><?php echo htmlspecialchars($cita->CIT_NOMBRE); ?></td>
                        <td><?php echo htmlspecialchars($cita->SER_TIPO_SERVICIO); ?></td>
                        <td><?php echo htmlspecialchars($cita->NOMBRE_USUARIO); ?></td>
                        <td>
                            <a href="<?php echo BASE_URL; ?>/citas/edit/<?php echo $cita->CIT_ID; ?>" class="btn btn-sm btn-warning">Editar</a>
                            <a href="<?php echo BASE_URL; ?>/citas/delete/<?php echo $cita->CIT_ID; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de que quieres eliminar esta cita?');">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../app/views/layouts/footer.php'; // Asumiendo que tienes un footer ?>