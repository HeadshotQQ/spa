<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/dashboard.css">

<div class="dashboard-container">
    <div class="dashboard-header cliente">
        <h1 class="dashboard-title">
            <i class="fas fa-user-circle"></i>
            ¡Hola, <?= $_SESSION['usuario_logueado']['USU_NOMBRE'] ?? 'Cliente' ?>!
        </h1>
        <p class="dashboard-subtitle">
            Bienvenido a tu espacio de bienestar en SPA Beauty. ¿Cómo te sientes hoy?
        </p>
    </div>

    <div class="dashboard-stats">
        <div class="stat-card cliente">
            <div class="stat-icon cliente">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="stat-number">3</div>
            <div class="stat-label">Citas Programadas</div>
        </div>
        
        <div class="stat-card cliente">
            <div class="stat-icon cliente">
                <i class="fas fa-spa"></i>
            </div>
            <div class="stat-number">8</div>
            <div class="stat-label">Servicios Disfrutados</div>
        </div>
        
        <div class="stat-card cliente">
            <div class="stat-icon cliente">
                <i class="fas fa-star"></i>
            </div>
            <div class="stat-number">4.8</div>
            <div class="stat-label">Calificación Promedio</div>
        </div>
        
        <div class="stat-card cliente">
            <div class="stat-icon cliente">
                <i class="fas fa-gift"></i>
            </div>
            <div class="stat-number">2</div>
            <div class="stat-label">Promociones Activas</div>
        </div>
    </div>

    <div class="dashboard-grid">
        <a href="<?= BASE_URL ?>/citas/index" class="dashboard-card cliente">
            <div class="dashboard-card-icon cliente">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <h3 class="dashboard-card-title">Mis Citas</h3>
            <p class="dashboard-card-description">
                Gestiona tus citas programadas, cancela o reprograma según necesites.
            </p>
            <span class="dashboard-card-action cliente">
                Ver mis citas <i class="fas fa-arrow-right"></i>
            </span>
        </a>

        <a href="<?= BASE_URL ?>/citas/register" class="dashboard-card cliente">
            <div class="dashboard-card-icon cliente">
                <i class="fas fa-calendar-plus"></i>
            </div>
            <h3 class="dashboard-card-title">Nueva Cita</h3>
            <p class="dashboard-card-description">
                Reserva tu próxima sesión de relajación y bienestar.
            </p>
            <span class="dashboard-card-action cliente">
                Reservar ahora <i class="fas fa-arrow-right"></i>
            </span>
        </a>

        <a href="<?= BASE_URL ?>/servicio/index" class="dashboard-card cliente">
            <div class="dashboard-card-icon cliente">
                <i class="fas fa-spa"></i>
            </div>
            <h3 class="dashboard-card-title">Nuestros Servicios</h3>
            <p class="dashboard-card-description">
                Descubre todos los tratamientos y servicios que ofrecemos.
            </p>
            <span class="dashboard-card-action cliente">
                Explorar servicios <i class="fas fa-arrow-right"></i>
            </span>
        </a>

        <a href="<?= BASE_URL ?>/calificacion/register" class="dashboard-card cliente">
            <div class="dashboard-card-icon cliente">
                <i class="fas fa-star"></i>
            </div>
            <h3 class="dashboard-card-title">Calificar Servicio</h3>
            <p class="dashboard-card-description">
                Comparte tu experiencia y ayúdanos a mejorar.
            </p>
            <span class="dashboard-card-action cliente">
                Dejar calificación <i class="fas fa-arrow-right"></i>
            </span>
        </a>

        <a href="<?= BASE_URL ?>/usuario/edit/<?= $_SESSION['usuario_logueado']['USU_ID'] ?? '' ?>" class="dashboard-card cliente">
            <div class="dashboard-card-icon cliente">
                <i class="fas fa-user-edit"></i>
            </div>
            <h3 class="dashboard-card-title">Mi Perfil</h3>
            <p class="dashboard-card-description">
                Actualiza tu información personal y preferencias.
            </p>
            <span class="dashboard-card-action cliente">
                Editar perfil <i class="fas fa-arrow-right"></i>
            </span>
        </a>

        <a href="<?= BASE_URL ?>/calificacion/index" class="dashboard-card cliente">
            <div class="dashboard-card-icon cliente">
                <i class="fas fa-history"></i>
            </div>
            <h3 class="dashboard-card-title">Mi Historial</h3>
            <p class="dashboard-card-description">
                Revisa tus calificaciones y experiencias anteriores.
            </p>
            <span class="dashboard-card-action cliente">
                Ver historial <i class="fas fa-arrow-right"></i>
            </span>
        </a>
    </div>

    <div class="recent-activity">
        <h3 class="recent-activity-title">
            <i class="fas fa-clock"></i>
            Actividad Reciente
        </h3>
        
        <div class="activity-item">
            <div class="activity-icon cliente">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="activity-content">
                <div class="activity-title">Cita de Masaje Relajante</div>
                <div class="activity-description">Confirmada para el 15 de Diciembre a las 2:00 PM</div>
            </div>
            <div class="activity-time">Hace 2 horas</div>
        </div>
        
        <div class="activity-item">
            <div class="activity-icon cliente">
                <i class="fas fa-star"></i>
            </div>
            <div class="activity-content">
                <div class="activity-title">Calificación Enviada</div>
                <div class="activity-description">Calificaste tu servicio de Facial con 5 estrellas</div>
            </div>
            <div class="activity-time">Ayer</div>
        </div>
        
        <div class="activity-item">
            <div class="activity-icon cliente">
                <i class="fas fa-spa"></i>
            </div>
            <div class="activity-content">
                <div class="activity-title">Servicio Completado</div>
                <div class="activity-description">Facial Hidratante - Sesión de 60 minutos</div>
            </div>
            <div class="activity-time">Hace 3 días</div>
        </div>
    </div>

    <div class="quick-actions">
        <a href="<?= BASE_URL ?>/citas/register" class="quick-action-btn cliente">
            <i class="fas fa-calendar-plus"></i>
            Reservar Cita
        </a>
        
        <a href="<?= BASE_URL ?>/servicio/index" class="quick-action-btn cliente">
            <i class="fas fa-spa"></i>
            Ver Servicios
        </a>
        
        <a href="<?= BASE_URL ?>/calificacion/register" class="quick-action-btn cliente">
            <i class="fas fa-star"></i>
            Calificar
        </a>
        
        <a href="<?= BASE_URL ?>/home/logout" class="quick-action-btn cliente">
            <i class="fas fa-sign-out-alt"></i>
            Cerrar Sesión
        </a>
    </div>
</div>
