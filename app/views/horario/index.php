<div class="card fade-in-up">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h3 style="font-family: var(--font-primary); color: var(--charcoal);"><i class="fas fa-clock"></i> Gestión de Horarios</h3>
        <a href="<?= BASE_URL ?>/horario/register" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nuevo Horario
        </a>
    </div>

    <?php if (isset($_GET['exito'])): ?>
        <div class="success" style="margin-bottom: 1rem;">
            ¡Horario registrado con éxito!
        </div>
    <?php endif; ?>

    <?php if (empty($data)): ?>
        <div class="no-data">
            <i class="fas fa-calendar-times"></i>
            <h3>No hay horarios registrados</h3>
            <p>Comienza agregando el primer horario de trabajo al sistema.</p>
            <a href="<?= BASE_URL ?>/horario/register" class="btn btn-primary">
                <i class="fas fa-plus-circle"></i> Crear Primer Horario
            </a>
        </div>
    <?php else: ?>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th><i class="fas fa-calendar-day"></i> Día</th>
                        <th><i class="fas fa-user-tie"></i> Empleado</th>
                        <th><i class="fas fa-sign-in-alt"></i> Hora de Entrada</th>
                        <th><i class="fas fa-sign-out-alt"></i> Hora de Salida</th>
                        <th><i class="fas fa-cogs"></i> Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data as $fila) : ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($fila->HOR_DIA) ?></strong></td>
                            <td><?= htmlspecialchars($fila->nombre_empleado) ?></td>
                            <td><span class="badge badge-time"><?= date('h:i A', strtotime($fila->HOR_ENTRADA)) ?></span></td>
                            <td><span class="badge badge-time"><?= date('h:i A', strtotime($fila->HOR_SALIDA)) ?></span></td>
                            <td>
                                <div class="actions">
                                    <a href="<?= BASE_URL ?>/horario/edit/<?= $fila->HOR_ID ?>" class="edit-btn">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                    <a href="<?= BASE_URL ?>/horario/delete/<?= $fila->HOR_ID ?>" 
                                       class="delete-btn" 
                                       onclick="return confirm('¿Está seguro de eliminar este horario?')">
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