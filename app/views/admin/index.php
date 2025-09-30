<div class="card fade-in-up">
    <h1 style="font-family: var(--font-primary); font-size: 3rem; color: var(--charcoal); text-align: center; margin-bottom: 1rem;">
        <i class="fas fa-crown" style="color: var(--primary-gold); margin-right: 1rem;"></i>
        Panel de Administración
    </h1>
    <p class="luxury-quote" style="margin-bottom: 0;">
        Bienvenido al sistema de gestión del SPA Beauty
    </p>
</div>

<div class="grid grid-3">
    <a href="<?= BASE_URL ?>/usuario/index" class="dashboard-card">
        <i class="fas fa-users"></i>
        <h3>Usuarios</h3>
        <p>Gestionar clientes y empleados</p>
    </a>

    <a href="<?= BASE_URL ?>/servicio/index" class="dashboard-card">
        <i class="fas fa-spa"></i>
        <h3>Servicios</h3>
        <p>Tratamientos y terapias</p>
    </a>

    <a href="<?= BASE_URL ?>/citas/index" class="dashboard-card">
        <i class="fas fa-calendar-alt"></i>
        <h3>Citas</h3>
        <p>Reservas y programación</p>
    </a>

    <a href="<?= BASE_URL ?>/horario/index" class="dashboard-card">
        <i class="fas fa-clock"></i>
        <h3>Horarios</h3>
        <p>Disponibilidad del personal</p>
    </a>

    <a href="<?= BASE_URL ?>/calificacion/index" class="dashboard-card">
        <i class="fas fa-star"></i>
        <h3>Calificaciones</h3>
        <p>Reseñas y feedback</p>
    </a>

    <a href="<?= BASE_URL ?>/reporte/index" class="dashboard-card">
        <i class="fas fa-chart-bar"></i>
        <h3>Reportes</h3>
        <p>Análisis y estadísticas</p>
    </a>
</div>

<div class="grid grid-2" style="margin-top: 3rem;">
    <div class="card">
        <h3><i class="fas fa-plus-circle"></i> Acciones Rápidas</h3>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap; margin-top: 1rem;">
            <a href="<?= BASE_URL ?>/usuario/registrar" class="btn btn-primary">
                <i class="fas fa-user-plus"></i> Nuevo Usuario
            </a>
            <a href="<?= BASE_URL ?>/servicio/registrar" class="btn btn-success">
                <i class="fas fa-spa"></i> Nuevo Servicio
            </a>
            <a href="<?= BASE_URL ?>/citas/registrar" class="btn btn-info">
                <i class="fas fa-calendar-plus"></i> Nueva Cita
            </a>
            <a href="<?= BASE_URL ?>/horario/registrar" class="btn btn-warning">
                <i class="fas fa-clock"></i> Nuevo Horario
            </a>
        </div>
    </div>

    <div class="card">
        <h3><i class="fas fa-chart-line"></i> Resumen del Día</h3>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 1rem;">
            <div style="text-align: center; padding: 1rem; background: var(--light-gradient); border-radius: var(--border-radius);">
                <h4 style="color: var(--primary-color); margin: 0;">12</h4>
                <p style="margin: 0; color: var(--text-secondary);">Citas Hoy</p>
            </div>
            <div style="text-align: center; padding: 1rem; background: var(--light-gradient); border-radius: var(--border-radius);">
                <h4 style="color: var(--success-color); margin: 0;">8</h4>
                <p style="margin: 0; color: var(--text-secondary);">Completadas</p>
            </div>
        </div>
    </div>
</div>
