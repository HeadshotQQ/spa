<?php
require_once __DIR__ . '/../../config/config.php';

class adminController extends Controller {

    public function index() {
        // Verificar que el usuario esté logueado
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['usuario_logueado'])) {
            header('location:'.BASE_URL.'/home/login');
            exit;
        }
        
        // Verificar que el usuario sea admin
        if (isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] !== 'admin') {
            header('location:'.BASE_URL.'/home/logout');
            exit;
        }
        
        $this->view('admin/index');
    }
}
