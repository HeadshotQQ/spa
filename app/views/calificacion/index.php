<div class="card fade-in-up">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h3 style="font-family: var(--font-primary); color: var(--charcoal);"><i class="fas fa-star"></i> Gestión de Calificaciones</h3>
        <a href="<?= BASE_URL ?>/calificacion/register" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nueva Calificación
        </a>
    </div>

    <?php if (isset($_GET['error']) && $_GET['error'] == 'delete_failed'): ?>
        <div class="error" style="margin-bottom: 1rem;">
            No se pudo eliminar la calificación. Es posible que esté asociada a otros registros.
        </div>
    <?php endif; ?>

    <?php if (empty($data)): ?>
        <div class="no-data">
            <i class="fas fa-star-half-alt"></i>
            <h3>No hay calificaciones registradas</h3>
            <p>Comienza agregando la primera calificación al sistema</p>
            <a href="<?= BASE_URL ?>/calificacion/register" class="btn btn-primary">
                <i class="fas fa-star"></i> Crear Primera Calificación
            </a>
        </div>
    <?php else: ?>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th><i class="fas fa-hashtag"></i> ID</th>
                        <th><i class="fas fa-smile"></i> Calificación del Cliente</th>
                        <th><i class="fas fa-cogs"></i> Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data as $fila) : ?>
                        <tr>
                            <td><strong>#<?= $fila->CAL_ID ?></strong></td>
                            <td>
                                <span class="badge badge-rating" style="font-size: 1.1rem;">
                                    <?= htmlspecialchars($fila->CAL_CALIFICACION_CLIENTE) ?>
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="<?= BASE_URL ?>/calificacion/edit/<?= $fila->CAL_ID ?>" class="edit-btn">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                    <a href="<?= BASE_URL ?>/calificacion/delete/<?= $fila->CAL_ID ?>" 
                                       class="delete-btn" 
                                       onclick="return confirm('¿Está seguro de eliminar esta calificación?')">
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