<?php
require_once __DIR__ . '/../../config/config.php';
// El modelo se carga a través de $this->model(), no es necesario el require_once aquí.
class calificacionController extends Controller{

    public function index(){
        $this->verificarSesion();
        $mdl   =  $this->model('calificacion');
        $datos =  $mdl->listar();
        $this->view('calificacion/index', $datos);
    }

    public function register(){
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            $datos = [
                'calificacion' => trim($_POST["calificacion"])
            ];

            $mdl   =  $this->model('calificacion');
            if($mdl->registrar($datos)){
                header('location:'.BASE_URL.'/calificacion/index');
                exit;
            } else {
                // Volver a mostrar el formulario con un mensaje de error
                $this->view('calificacion/registrar', ['error' => 'No se pudo registrar la calificación.']);
            }
        }else{
            $this->view('calificacion/registrar');
        }
    }

     public function delete($id){
        $mdl = $this->model('calificacion');
        if ($mdl->eliminar($id)) {
            header('location:'.BASE_URL."/calificacion/index");
        } else {
            // Redirigir con un mensaje de error (una mejor alternativa a die())
            header('location:'.BASE_URL."/calificacion/index?error=delete_failed");
        }
    }

     public function edit($id){
        $mdl = $this->model('calificacion');
        $calificacion = $mdl->obtenerPorId($id);
        
        if($calificacion){
            $this->view('calificacion/editar', $calificacion);
        } else {
            header('location:'.BASE_URL.'/calificacion/index');
        }
    }

    public function update(){
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            $datos = [
                'id' => trim($_POST["id"]),
                'calificacion' => trim($_POST["calificacion"])
            ];

            $mdl = $this->model('calificacion');
            if($mdl->actualizar($datos)){
                header('location:'.BASE_URL.'/calificacion/index');
                exit;
            } else {
                // Convertir el array a objeto para ser consistente con el método edit()
                $calificacionObject = (object) [
                    'CAL_ID' => $datos['id'],
                    'CAL_CALIFICACION_CLIENTE' => $datos['calificacion']
                ];
                $calificacionObject->error = 'No se pudo actualizar la calificación';
                $this->view('calificacion/editar', $calificacionObject);
            }
        } else {
            header('location:'.BASE_URL.'/calificacion/index');
        }
    }
}
