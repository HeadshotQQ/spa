<div class="card fade-in-up">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h3 style="font-family: var(--font-primary); color: var(--charcoal);"><i class="fas fa-spa"></i> Gestión de Servicios</h3>
        <a href="<?= BASE_URL ?>/servicio/register" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nuevo Servicio
        </a>
    </div>

    <?php if (empty($data)): ?>
        <div class="no-data">
            <i class="fas fa-spa"></i>
            <h3>No hay servicios registrados</h3>
            <p>Comienza agregando el primer servicio al sistema</p>
            <a href="<?= BASE_URL ?>/servicio/register" class="btn btn-primary">
                <i class="fas fa-spa"></i> Crear Primer Servicio
            </a>
        </div>
    <?php else: ?>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th><i class="fas fa-hashtag"></i> ID</th>
                        <th><i class="fas fa-align-left"></i> Descripción</th>
                        <th><i class="fas fa-tags"></i> Tipo</th>
                        <th><i class="fas fa-dollar-sign"></i> Precio</th>
                        <th><i class="fas fa-clock"></i> Duración</th>
                        <th><i class="fas fa-cogs"></i> Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data as $fila) : ?>
                        <tr>
                            <td><strong>#<?= $fila->SER_ID ?></strong></td>
                            <td>
                                <div style="max-width: 300px;">
                                    <span style="font-weight: 600; color: var(--charcoal); display: block; margin-bottom: 0.5rem;">
                                        <?= $fila->SER_DESCRIPCION ?>
                                    </span>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-servicio">
                                    <i class="fas fa-tags"></i>
                                    <?= $fila->SER_TIPO_SERVICIO ?>
                                </span>
                            </td>
                            <td>
                                <span style="background: var(--gradient-primary); color: var(--pure-white); padding: 0.5rem 1rem; border-radius: var(--border-radius); font-weight: 600; font-size: 1.1rem;">
                                    $<?= number_format($fila->SER_PRECIO, 0, ',', '.') ?>
                                </span>
                            </td>
                            <td>
                                <span style="background: var(--gradient-secondary); padding: 0.5rem 1rem; border-radius: var(--border-radius); font-weight: 600; color: var(--charcoal);">
                                    <?php
                                        // Parsea el formato HH:MM:SS para obtener los minutos totales
                                        $durationParts = explode(':', $fila->SER_DURACION);
                                        $hours = (int)($durationParts[0] ?? 0);
                                        $minutes = (int)($durationParts[1] ?? 0);
                                        $totalMinutes = ($hours * 60) + $minutes;
                                        echo $totalMinutes;
                                    ?> min
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="<?= BASE_URL ?>/servicio/edit/<?= $fila->SER_ID ?>" class="edit-btn">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                    <a href="<?= BASE_URL ?>/servicio/delete/<?= $fila->SER_ID ?>" 
                                       class="delete-btn" 
                                       onclick="return confirmDelete('¿Está seguro de eliminar este servicio?')">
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