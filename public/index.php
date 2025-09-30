<?php
// 1. Mostrar todos los errores (solo para desarrollo)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 2. Cargar el archivo de configuración PRIMERO
require_once '../config/config.php';

// 3. Cargar las clases principales del núcleo (core)
require_once '../app/core/App.php';
require_once '../app/core/Controller.php';
require_once '../app/core/Database.php';

// 4. Iniciar la sesión
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 5. Iniciar la aplicación
$app = new App();
?>