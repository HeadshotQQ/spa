<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/dashboard.css">

<div class="dashboard-container">
    <div class="dashboard-header empleado">
        <h1 class="dashboard-title">
            <i class="fas fa-calendar-alt"></i>
            Mis Citas
        </h1>
        <p class="dashboard-subtitle">
            Gestiona todas tus citas programadas y próximas sesiones
        </p>
    </div>

    <div class="dashboard-stats">
        <div class="stat-card empleado">
            <div class="stat-icon empleado">
                <i class="fas fa-calendar-day"></i>
            </div>
            <div class="stat-number">5</div>
            <div class="stat-label">Citas Hoy</div>
        </div>
        
        <div class="stat-card empleado">
            <div class="stat-icon empleado">
                <i class="fas fa-calendar-week"></i>
            </div>
            <div class="stat-number">18</div>
            <div class="stat-label">Esta Semana</div>
        </div>
        
        <div class="stat-card empleado">
            <div class="stat-icon empleado">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-number">6.5h</div>
            <div class="stat-label">Horas Programadas</div>
        </div>
        
        <div class="stat-card empleado">
            <div class="stat-icon empleado">
                <i class="fas fa-star"></i>
            </div>
            <div class="stat-number">4.9</div>
            <div class="stat-label">Calificación Promedio</div>
        </div>
    </div>

    <div class="recent-activity">
        <h3 class="recent-activity-title">
            <i class="fas fa-calendar-check"></i>
            Citas de Hoy
        </h3>
        
        <div class="activity-item">
            <div class="activity-icon empleado">
                <i class="fas fa-spa"></i>
            </div>
            <div class="activity-content">
                <div class="activity-title">Facial Hidratante - María González</div>
                <div class="activity-description">Sala 2 - Duración: 60 minutos</div>
            </div>
            <div class="activity-time">10:00 AM</div>
        </div>
        
        <div class="activity-item">
            <div class="activity-icon empleado">
                <i class="fas fa-spa"></i>
            </div>
            <div class="activity-content">
                <div class="activity-title">Masaje Relajante - Ana Rodríguez</div>
                <div class="activity-description">Sala 1 - Duración: 90 minutos</div>
            </div>
            <div class="activity-time">2:00 PM</div>
        </div>
        
        <div class="activity-item">
            <div class="activity-icon empleado">
                <i class="fas fa-spa"></i>
            </div>
            <div class="activity-content">
                <div class="activity-title">Manicure Premium - Laura Martínez</div>
                <div class="activity-description">Sala 3 - Duración: 45 minutos</div>
            </div>
            <div class="activity-time">4:30 PM</div>
        </div>
    </div>

    <div class="quick-actions">
        <a href="<?= BASE_URL ?>/citas/index" class="quick-action-btn empleado">
            <i class="fas fa-list"></i>
            Ver Todas las Citas
        </a>
        
        <a href="<?= BASE_URL ?>/horario/index" class="quick-action-btn empleado">
            <i class="fas fa-clock"></i>
            Mi Horario
        </a>
        
        <a href="<?= BASE_URL ?>/empleado/index" class="quick-action-btn empleado">
            <i class="fas fa-home"></i>
            Volver al Panel
        </a>
    </div>
</div>