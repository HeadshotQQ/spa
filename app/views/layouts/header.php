<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPA Beauty - Sistema de Gestión</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,500;1,600;1,700;1,800;1,900&family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet">
</head>
<body>
    <header class="header">
        <div class="container">
            <?php 
            $rol = $_SESSION['usuario_rol'] ?? '';
            $logoLink = match($rol) {
                'admin' => BASE_URL . '/admin/index',
                'empleado' => BASE_URL . '/empleado/index',
                'cliente' => BASE_URL . '/cliente/index',
                default => BASE_URL . '/home/login'
            };
            ?>
            <a href="<?= $logoLink ?>" class="logo">
                <img src="<?= BASE_URL ?>/assets/img/logo.png" alt="Spa Beauty Logo" style="max-width: 250px; height: auto; margin-bottom: 1rem;">
            </a>
            
            <?php if(isset($_SESSION['usuario_logueado'])): ?>
            <nav class="nav">
                <?php if($rol == 'admin'): ?>
                    <!-- Navegación para Administrador -->
                    <a href="<?= BASE_URL ?>/admin/index" class="<?= basename($_SERVER['REQUEST_URI']) == 'admin' ? 'active' : '' ?>">
                        <i class="fas fa-crown"></i> Panel Admin
                    </a>
                    <a href="<?= BASE_URL ?>/usuario/index" class="<?= strpos($_SERVER['REQUEST_URI'], 'usuario') !== false ? 'active' : '' ?>">
                        <i class="fas fa-users"></i> Usuarios
                    </a>
                    <a href="<?= BASE_URL ?>/servicio/index" class="<?= strpos($_SERVER['REQUEST_URI'], 'servicio') !== false ? 'active' : '' ?>">
                        <i class="fas fa-spa"></i> Servicios
                    </a>
                    <a href="<?= BASE_URL ?>/citas/index" class="<?= strpos($_SERVER['REQUEST_URI'], 'citas') !== false ? 'active' : '' ?>">
                        <i class="fas fa-calendar-alt"></i> Citas
                    </a>
                    <a href="<?= BASE_URL ?>/horario/index" class="<?= strpos($_SERVER['REQUEST_URI'], 'horario') !== false ? 'active' : '' ?>">
                        <i class="fas fa-clock"></i> Horarios
                    </a>
                    <a href="<?= BASE_URL ?>/calificacion/index" class="<?= strpos($_SERVER['REQUEST_URI'], 'calificacion') !== false ? 'active' : '' ?>">
                        <i class="fas fa-star"></i> Calificaciones
                    </a>
                    <a href="<?= BASE_URL ?>/reporte/index" class="<?= strpos($_SERVER['REQUEST_URI'], 'reporte') !== false ? 'active' : '' ?>">
                        <i class="fas fa-chart-bar"></i> Reportes
                    </a>
                <?php elseif($rol == 'empleado'): ?>
                    <!-- Navegación para Empleado -->
                    <a href="<?= BASE_URL ?>/empleado/index" class="<?= strpos($_SERVER['REQUEST_URI'], 'empleado') !== false ? 'active' : '' ?>">
                        <i class="fas fa-user-tie"></i> Mi Panel
                    </a>
                    <a href="<?= BASE_URL ?>/citas/index" class="<?= strpos($_SERVER['REQUEST_URI'], 'citas') !== false ? 'active' : '' ?>">
                        <i class="fas fa-calendar-alt"></i> Mis Citas
                    </a>
                    <a href="<?= BASE_URL ?>/horario/index" class="<?= strpos($_SERVER['REQUEST_URI'], 'horario') !== false ? 'active' : '' ?>">
                        <i class="fas fa-clock"></i> Mi Horario
                    </a>
                    <a href="<?= BASE_URL ?>/servicio/index" class="<?= strpos($_SERVER['REQUEST_URI'], 'servicio') !== false ? 'active' : '' ?>">
                        <i class="fas fa-spa"></i> Servicios
                    </a>
                    <a href="<?= BASE_URL ?>/calificacion/index" class="<?= strpos($_SERVER['REQUEST_URI'], 'calificacion') !== false ? 'active' : '' ?>">
                        <i class="fas fa-star"></i> Calificaciones
                    </a>
                <?php elseif($rol == 'cliente'): ?>
                    <!-- Navegación para Cliente -->
                    <a href="<?= BASE_URL ?>/cliente/index" class="<?= strpos($_SERVER['REQUEST_URI'], 'cliente') !== false ? 'active' : '' ?>">
                        <i class="fas fa-user-circle"></i> Mi Área
                    </a>
                    <a href="<?= BASE_URL ?>/citas/index" class="<?= strpos($_SERVER['REQUEST_URI'], 'citas') !== false ? 'active' : '' ?>">
                        <i class="fas fa-calendar-alt"></i> Mis Citas
                    </a>
                    <a href="<?= BASE_URL ?>/citas/register" class="<?= strpos($_SERVER['REQUEST_URI'], 'citas/register') !== false ? 'active' : '' ?>">
                        <i class="fas fa-calendar-plus"></i> Reservar
                    </a>
                    <a href="<?= BASE_URL ?>/servicio/index" class="<?= strpos($_SERVER['REQUEST_URI'], 'servicio') !== false ? 'active' : '' ?>">
                        <i class="fas fa-spa"></i> Servicios
                    </a>
                    <a href="<?= BASE_URL ?>/calificacion/register" class="<?= strpos($_SERVER['REQUEST_URI'], 'calificacion/register') !== false ? 'active' : '' ?>">
                        <i class="fas fa-star"></i> Calificar
                    </a>
                <?php endif; ?>
                
                <a href="<?= BASE_URL ?>/home/logout" class="btn btn-outline">
                    <i class="fas fa-sign-out-alt"></i> Salir
                </a>
            </nav>
            <?php endif; ?>
            
            <button class="menu-toggle" onclick="toggleMobileMenu()">
                <i class="fas fa-bars"></i>
            </button>
            
            <?php if(isset($_SESSION['usuario_logueado'])): ?>
            <div class="mobile-menu" id="mobileMenu">
                <nav class="nav">
                    <?php if($rol == 'admin'): ?>
                        <!-- Navegación móvil para Administrador -->
                        <a href="<?= BASE_URL ?>/admin/index" class="<?= basename($_SERVER['REQUEST_URI']) == 'admin' ? 'active' : '' ?>">
                            <i class="fas fa-crown"></i> Panel Admin
                        </a>
                        <a href="<?= BASE_URL ?>/usuario/index" class="<?= strpos($_SERVER['REQUEST_URI'], 'usuario') !== false ? 'active' : '' ?>">
                            <i class="fas fa-users"></i> Usuarios
                        </a>
                        <a href="<?= BASE_URL ?>/servicio/index" class="<?= strpos($_SERVER['REQUEST_URI'], 'servicio') !== false ? 'active' : '' ?>">
                            <i class="fas fa-spa"></i> Servicios
                        </a>
                        <a href="<?= BASE_URL ?>/citas/index" class="<?= strpos($_SERVER['REQUEST_URI'], 'citas') !== false ? 'active' : '' ?>">
                            <i class="fas fa-calendar-alt"></i> Citas
                        </a>
                        <a href="<?= BASE_URL ?>/horario/index" class="<?= strpos($_SERVER['REQUEST_URI'], 'horario') !== false ? 'active' : '' ?>">
                            <i class="fas fa-clock"></i> Horarios
                        </a>
                        <a href="<?= BASE_URL ?>/calificacion/index" class="<?= strpos($_SERVER['REQUEST_URI'], 'calificacion') !== false ? 'active' : '' ?>">
                            <i class="fas fa-star"></i> Calificaciones
                        </a>
                        <a href="<?= BASE_URL ?>/reporte/index" class="<?= strpos($_SERVER['REQUEST_URI'], 'reporte') !== false ? 'active' : '' ?>">
                            <i class="fas fa-chart-bar"></i> Reportes
                        </a>
                    <?php elseif($rol == 'empleado'): ?>
                        <!-- Navegación móvil para Empleado -->
                        <a href="<?= BASE_URL ?>/empleado/index" class="<?= strpos($_SERVER['REQUEST_URI'], 'empleado') !== false ? 'active' : '' ?>">
                            <i class="fas fa-user-tie"></i> Mi Panel
                        </a>
                        <a href="<?= BASE_URL ?>/citas/index" class="<?= strpos($_SERVER['REQUEST_URI'], 'citas') !== false ? 'active' : '' ?>">
                            <i class="fas fa-calendar-alt"></i> Mis Citas
                        </a>
                        <a href="<?= BASE_URL ?>/horario/index" class="<?= strpos($_SERVER['REQUEST_URI'], 'horario') !== false ? 'active' : '' ?>">
                            <i class="fas fa-clock"></i> Mi Horario
                        </a>
                        <a href="<?= BASE_URL ?>/servicio/index" class="<?= strpos($_SERVER['REQUEST_URI'], 'servicio') !== false ? 'active' : '' ?>">
                            <i class="fas fa-spa"></i> Servicios
                        </a>
                        <a href="<?= BASE_URL ?>/calificacion/index" class="<?= strpos($_SERVER['REQUEST_URI'], 'calificacion') !== false ? 'active' : '' ?>">
                            <i class="fas fa-star"></i> Calificaciones
                        </a>
                    <?php elseif($rol == 'cliente'): ?>
                        <!-- Navegación móvil para Cliente -->
                        <a href="<?= BASE_URL ?>/cliente/index" class="<?= strpos($_SERVER['REQUEST_URI'], 'cliente') !== false ? 'active' : '' ?>">
                            <i class="fas fa-user-circle"></i> Mi Área
                        </a>
                        <a href="<?= BASE_URL ?>/citas/index" class="<?= strpos($_SERVER['REQUEST_URI'], 'citas') !== false ? 'active' : '' ?>">
                            <i class="fas fa-calendar-alt"></i> Mis Citas
                        </a>
                        <a href="<?= BASE_URL ?>/citas/register" class="<?= strpos($_SERVER['REQUEST_URI'], 'citas/register') !== false ? 'active' : '' ?>">
                            <i class="fas fa-calendar-plus"></i> Reservar
                        </a>
                        <a href="<?= BASE_URL ?>/servicio/index" class="<?= strpos($_SERVER['REQUEST_URI'], 'servicio') !== false ? 'active' : '' ?>">
                            <i class="fas fa-spa"></i> Servicios
                        </a>
                        <a href="<?= BASE_URL ?>/calificacion/register" class="<?= strpos($_SERVER['REQUEST_URI'], 'calificacion/register') !== false ? 'active' : '' ?>">
                            <i class="fas fa-star"></i> Calificar
                        </a>
                    <?php endif; ?>
                    
                    <a href="<?= BASE_URL ?>/home/logout" class="btn btn-outline">
                        <i class="fas fa-sign-out-alt"></i> Salir
                    </a>
                </nav>
            </div>
            <?php endif; ?>
        </div>
    </header>
    
    <div class="container">
