<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/dashboard.css">

<div class="dashboard-container">
    <div class="dashboard-header empleado">
        <h1 class="dashboard-title">
            <i class="fas fa-user-tie"></i>
            ¡Hola, <?= $_SESSION['usuario_logueado']['USU_NOMBRE'] ?? 'Empleado' ?>!
        </h1>
        <p class="dashboard-subtitle">
            Bienvenido a tu área de trabajo. ¿Listo para un día productivo?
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
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-number">8h</div>
            <div class="stat-label">Horas Trabajadas</div>
        </div>
        
        <div class="stat-card empleado">
            <div class="stat-icon empleado">
                <i class="fas fa-star"></i>
            </div>
            <div class="stat-number">4.9</div>
            <div class="stat-label">Calificación Promedio</div>
        </div>
        
        <div class="stat-card empleado">
            <div class="stat-icon empleado">
                <i class="fas fa-spa"></i>
            </div>
            <div class="stat-number">12</div>
            <div class="stat-label">Servicios Completados</div>
        </div>
    </div>

    <div class="dashboard-grid">
        <a href="<?= BASE_URL ?>/citas/index" class="dashboard-card empleado">
            <div class="dashboard-card-icon empleado">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <h3 class="dashboard-card-title">Mis Citas</h3>
            <p class="dashboard-card-description">
                Revisa y gestiona todas tus citas programadas para hoy y los próximos días.
            </p>
            <span class="dashboard-card-action empleado">
                Ver citas <i class="fas fa-arrow-right"></i>
            </span>
        </a>

        <a href="<?= BASE_URL ?>/horario/index" class="dashboard-card empleado">
            <div class="dashboard-card-icon empleado">
                <i class="fas fa-clock"></i>
            </div>
            <h3 class="dashboard-card-title">Mi Horario</h3>
            <p class="dashboard-card-description">
                Consulta y actualiza tu horario de trabajo y disponibilidad.
            </p>
            <span class="dashboard-card-action empleado">
                Ver horario <i class="fas fa-arrow-right"></i>
            </span>
        </a>

        <a href="<?= BASE_URL ?>/servicio/index" class="dashboard-card empleado">
            <div class="dashboard-card-icon empleado">
                <i class="fas fa-spa"></i>
            </div>
            <h3 class="dashboard-card-title">Servicios</h3>
            <p class="dashboard-card-description">
                Consulta los servicios disponibles y sus detalles técnicos.
            </p>
            <span class="dashboard-card-action empleado">
                Ver servicios <i class="fas fa-arrow-right"></i>
            </span>
        </a>

        <a href="<?= BASE_URL ?>/calificacion/index" class="dashboard-card empleado">
            <div class="dashboard-card-icon empleado">
                <i class="fas fa-star"></i>
            </div>
            <h3 class="dashboard-card-title">Calificaciones</h3>
            <p class="dashboard-card-description">
                Revisa las calificaciones y comentarios de tus clientes.
            </p>
            <span class="dashboard-card-action empleado">
                Ver calificaciones <i class="fas fa-arrow-right"></i>
            </span>
        </a>

        <a href="<?= BASE_URL ?>/usuario/edit/<?= $_SESSION['usuario_logueado']['USU_ID'] ?? '' ?>" class="dashboard-card empleado">
            <div class="dashboard-card-icon empleado">
                <i class="fas fa-user-edit"></i>
            </div>
            <h3 class="dashboard-card-title">Mi Perfil</h3>
            <p class="dashboard-card-description">
                Actualiza tu información personal y datos de contacto.
            </p>
            <span class="dashboard-card-action empleado">
                Editar perfil <i class="fas fa-arrow-right"></i>
            </span>
        </a>

        <a href="<?= BASE_URL ?>/reporte/index" class="dashboard-card empleado">
            <div class="dashboard-card-icon empleado">
                <i class="fas fa-chart-bar"></i>
            </div>
            <h3 class="dashboard-card-title">Reportes</h3>
            <p class="dashboard-card-description">
                Genera reportes de tu rendimiento y servicios realizados.
            </p>
            <span class="dashboard-card-action empleado">
                Ver reportes <i class="fas fa-arrow-right"></i>
            </span>
        </a>
    </div>

    <div class="recent-activity">
        <h3 class="recent-activity-title">
            <i class="fas fa-tasks"></i>
            Agenda de Hoy
        </h3>
        
        <div class="activity-item">
            <div class="activity-icon empleado">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="activity-content">
                <div class="activity-title">Cita con María González</div>
                <div class="activity-description">Facial Hidratante - 10:00 AM - Sala 2</div>
            </div>
            <div class="activity-time">En 30 minutos</div>
        </div>
        
        <div class="activity-item">
            <div class="activity-icon empleado">
                <i class="fas fa-spa"></i>
            </div>
            <div class="activity-content">
                <div class="activity-title">Masaje Relajante</div>
                <div class="activity-description">Cliente: Ana Rodríguez - 2:00 PM - Sala 1</div>
            </div>
            <div class="activity-time">En 4 horas</div>
        </div>
        
        <div class="activity-item">
            <div class="activity-icon empleado">
                <i class="fas fa-star"></i>
            </div>
            <div class="activity-content">
                <div class="activity-title">Calificación Recibida</div>
                <div class="activity-description">5 estrellas por el servicio de Manicure de ayer</div>
            </div>
            <div class="activity-time">Hace 1 hora</div>
        </div>
    </div>

    <div class="quick-actions">
        <a href="<?= BASE_URL ?>/citas/index" class="quick-action-btn empleado">
            <i class="fas fa-calendar-alt"></i>
            Ver Citas
        </a>
        
        <a href="<?= BASE_URL ?>/horario/index" class="quick-action-btn empleado">
            <i class="fas fa-clock"></i>
            Mi Horario
        </a>
        
        <a href="<?= BASE_URL ?>/servicio/index" class="quick-action-btn empleado">
            <i class="fas fa-spa"></i>
            Servicios
        </a>
        
        <a href="<?= BASE_URL ?>/home/logout" class="quick-action-btn empleado">
            <i class="fas fa-sign-out-alt"></i>
            Cerrar Sesión
        </a>
    </div>
</div>
