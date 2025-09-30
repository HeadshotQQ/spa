<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/dashboard.css">

<div class="dashboard-container">
    <div class="dashboard-header empleado">
        <h1 class="dashboard-title">
            <i class="fas fa-clock"></i>
            Mi Horario
        </h1>
        <p class="dashboard-subtitle">
            Consulta y gestiona tu horario de trabajo y disponibilidad
        </p>
    </div>

    <div class="dashboard-stats">
        <div class="stat-card empleado">
            <div class="stat-icon empleado">
                <i class="fas fa-calendar-week"></i>
            </div>
            <div class="stat-number">40h</div>
            <div class="stat-label">Horas Semanales</div>
        </div>
        
        <div class="stat-card empleado">
            <div class="stat-icon empleado">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-number">8h</div>
            <div class="stat-label">Horas Hoy</div>
        </div>
        
        <div class="stat-card empleado">
            <div class="stat-icon empleado">
                <i class="fas fa-calendar-day"></i>
            </div>
            <div class="stat-number">5</div>
            <div class="stat-label">Días Laborales</div>
        </div>
        
        <div class="stat-card empleado">
            <div class="stat-icon empleado">
                <i class="fas fa-coffee"></i>
            </div>
            <div class="stat-number">1h</div>
            <div class="stat-label">Descanso Diario</div>
        </div>
    </div>

    <div class="recent-activity">
        <h3 class="recent-activity-title">
            <i class="fas fa-calendar-alt"></i>
            Horario Semanal
        </h3>
        
        <div class="activity-item">
            <div class="activity-icon empleado">
                <i class="fas fa-calendar-day"></i>
            </div>
            <div class="activity-content">
                <div class="activity-title">Lunes</div>
                <div class="activity-description">8:00 AM - 5:00 PM (9 horas)</div>
            </div>
            <div class="activity-time">Día laboral</div>
        </div>
        
        <div class="activity-item">
            <div class="activity-icon empleado">
                <i class="fas fa-calendar-day"></i>
            </div>
            <div class="activity-content">
                <div class="activity-title">Martes</div>
                <div class="activity-description">8:00 AM - 5:00 PM (9 horas)</div>
            </div>
            <div class="activity-time">Día laboral</div>
        </div>
        
        <div class="activity-item">
            <div class="activity-icon empleado">
                <i class="fas fa-calendar-day"></i>
            </div>
            <div class="activity-content">
                <div class="activity-title">Miércoles</div>
                <div class="activity-description">8:00 AM - 5:00 PM (9 horas)</div>
            </div>
            <div class="activity-time">Día laboral</div>
        </div>
        
        <div class="activity-item">
            <div class="activity-icon empleado">
                <i class="fas fa-calendar-day"></i>
            </div>
            <div class="activity-content">
                <div class="activity-title">Jueves</div>
                <div class="activity-description">8:00 AM - 5:00 PM (9 horas)</div>
            </div>
            <div class="activity-time">Día laboral</div>
        </div>
        
        <div class="activity-item">
            <div class="activity-icon empleado">
                <i class="fas fa-calendar-day"></i>
            </div>
            <div class="activity-content">
                <div class="activity-title">Viernes</div>
                <div class="activity-description">8:00 AM - 4:00 PM (8 horas)</div>
            </div>
            <div class="activity-time">Día laboral</div>
        </div>
        
        <div class="activity-item">
            <div class="activity-icon empleado">
                <i class="fas fa-calendar-day"></i>
            </div>
            <div class="activity-content">
                <div class="activity-title">Sábado</div>
                <div class="activity-description">Descanso</div>
            </div>
            <div class="activity-time">Día libre</div>
        </div>
        
        <div class="activity-item">
            <div class="activity-icon empleado">
                <i class="fas fa-calendar-day"></i>
            </div>
            <div class="activity-content">
                <div class="activity-title">Domingo</div>
                <div class="activity-description">Descanso</div>
            </div>
            <div class="activity-time">Día libre</div>
        </div>
    </div>

    <div class="quick-actions">
        <a href="<?= BASE_URL ?>/horario/index" class="quick-action-btn empleado">
            <i class="fas fa-edit"></i>
            Editar Horario
        </a>
        
        <a href="<?= BASE_URL ?>/citas/index" class="quick-action-btn empleado">
            <i class="fas fa-calendar-alt"></i>
            Ver Citas
        </a>
        
        <a href="<?= BASE_URL ?>/empleado/index" class="quick-action-btn empleado">
            <i class="fas fa-home"></i>
            Volver al Panel
        </a>
    </div>
</div>