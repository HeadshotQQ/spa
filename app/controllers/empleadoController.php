<?php
require_once __DIR__ . '/../../config/config.php';

class empleadoController extends Controller {

    public function index() {
        $this->verificarSesion();
        
        if (isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] !== 'empleado') {
            header('location:'.BASE_URL.'/home/logout');
            exit;
        }
        
        $this->view('empleado/index');
    }

    public function citas() {
        $this->verificarSesion();
        
        if (isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] !== 'empleado') {
            header('location:'.BASE_URL.'/home/logout');
            exit;
        }
        
        $this->view('empleado/citas');
    }

    public function horarios() {
        $this->verificarSesion();
        
        if (isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] !== 'empleado') {
            header('location:'.BASE_URL.'/home/logout');
            exit;
        }
        
        $this->view('empleado/horarios');
    }
}