<?php require_once '../app/views/layouts/header.php'; // Asumiendo que tienes un header ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Administrar Usuarios</h2>
        <a href="<?php echo BASE_URL; ?>/usuario/register" class="btn btn-primary">Crear Nuevo Usuario</a>
    </div>

    <table class="table table-striped table-bordered">
        <thead class="thead-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Email</th>
                <th>Rol</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($data)): ?>
                <tr>
                    <td colspan="6" class="text-center">No hay usuarios para mostrar.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($data as $usuario): ?>
                    <tr>
                        <!-- Sintaxis de Objeto: Se usa -> en lugar de [] -->
                        <td><?php echo htmlspecialchars($usuario->USU_ID); ?></td>
                        <td><?php echo htmlspecialchars($usuario->USU_NOMBRE); ?></td>
                        <td><?php echo htmlspecialchars($usuario->USU_APELLIDO); ?></td>
                        <td><?php echo htmlspecialchars($usuario->USU_CORREO_ELECTRONICO); ?></td>
                        <td><?php echo htmlspecialchars($usuario->USU_ROL); ?></td>
                        <td>
                            <a href="<?php echo BASE_URL; ?>/usuario/edit/<?php echo $usuario->USU_ID; ?>" class="btn btn-sm btn-warning">Editar</a>
                            <a href="<?php echo BASE_URL; ?>/usuario/delete/<?php echo $usuario->USU_ID; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de que quieres eliminar a este usuario?');">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../app/views/layouts/footer.php'; // Asumiendo que tienes un footer ?>