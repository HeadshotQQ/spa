<?php
require_once __DIR__ . '/correoHelper.php';

class Controller {

    public function model($modelo){
        require_once __DIR__ . '/../models/' . $modelo . '.php';
        return new $modelo;
    }


    public function view($view , $data = []){

        require_once '../app/views/layouts/header.php';
        require_once '../app/views/'.$view.'.php';
        require_once '../app/views/layouts/footer.php';
    }

    protected function verificarRol() {
        if(isset($_SESSION['usuario_logueado'])){
            // Verificar el rol del usuario
            $rol = $_SESSION['usuario_rol'];
            if ($rol == 'admin') {
                header('location:'.BASE_URL.'/admin/index');
                exit;
            } elseif ($rol == 'cliente') {
                header('location:'.BASE_URL.'/cliente/index');
                exit;
            } else {
                // Rol desconocido, redirigir a una página de error o a la página de inicio de sesión
                header('location:'.BASE_URL.'/home/logout');
                exit;
            }
        } else {
            header('location:'.BASE_URL.'/home/login');
            exit;
        }
    }

    // Método de ayuda para verificar si hay una sesión activa
    protected function verificarSesion() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['usuario_logueado'])) {
            header('location:'.BASE_URL.'/home/login');
            exit;
        }
        
        // Verificar recordatorios automáticamente cuando alguien inicia sesión
        verificarRecordatoriosPendientes();
    }
    
}

// $c = new Controller();
// $c->view('home/index')
// $c->view('usuario/registrar')
