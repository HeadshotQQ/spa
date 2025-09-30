<div class="card fade-in-up">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h3 style="font-family: var(--font-primary); color: var(--charcoal);"><i class="fas fa-chart-line"></i> Gestión de Reportes</h3>
        <a href="<?= BASE_URL ?>/reporte/register" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nuevo Reporte
        </a>
    </div>

    <?php if (isset($_GET['error']) && $_GET['error'] == 'delete_failed'): ?>
        <div class="error" style="margin-bottom: 1rem;">
            No se pudo eliminar el reporte.
        </div>
    <?php endif; ?>

    <?php if (empty($data)): ?>
        <div class="no-data">
            <i class="fas fa-file-alt"></i>
            <h3>No hay reportes registrados</h3>
            <p>Comienza agregando el primer reporte al sistema.</p>
            <a href="<?= BASE_URL ?>/reporte/register" class="btn btn-primary">
                <i class="fas fa-plus-circle"></i> Crear Primer Reporte
            </a>
        </div>
    <?php else: ?>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th><i class="fas fa-hashtag"></i> ID</th>
                        <th><i class="fas fa-spa"></i> Servicio</th>
                        <th><i class="fas fa-smile-beam"></i> Satisfacción</th>
                        <th><i class="fas fa-sort-numeric-up"></i> Cantidad</th>
                        <th><i class="fas fa-user-tie"></i> Empleado</th>
                        <th><i class="fas fa-cogs"></i> Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data as $fila) : ?>
                        <tr>
                            <td><strong>#<?= $fila->REP_ID ?></strong></td>
                            <td><?= htmlspecialchars($fila->REP_TIPO_SERVICIO) ?></td>
                            <td><span class="badge badge-satisfaction"><?= htmlspecialchars($fila->REP_SATISFACCION) ?></span></td>
                            <td><?= htmlspecialchars($fila->REP_CANTIDAD_SERVICIOS) ?></td>
                            <td><?= htmlspecialchars($fila->REP_EMPLEADO_OFRECIO) ?></td>
                            <td>
                                <div class="actions">
                                    <a href="<?= BASE_URL ?>/reporte/edit/<?= $fila->REP_ID ?>" class="edit-btn">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                    <a href="<?= BASE_URL ?>/reporte/delete/<?= $fila->REP_ID ?>" 
                                       class="delete-btn" 
                                       onclick="return confirm('¿Está seguro de eliminar este reporte?')">
                                        <i class="fas fa-trash"></i> Eliminar
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>