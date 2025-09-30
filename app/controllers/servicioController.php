<?php
require_once __DIR__ . '/../../config/config.php';
// El modelo se carga a través de $this->model(), no es necesario el require_once aquí.
class servicioController extends Controller{

    public function index(){
        $this->verificarSesion();
        $mdl   =  $this->model('servicio');
        $datos =  $mdl->listar();
        $this->view('servicio/index', $datos);
    }

    public function register(){
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            $minutes = (int)trim($_POST["duracion"]);
            $datos = [
                'descripcion' => trim($_POST["descripcion"]),
                'tipo' => trim($_POST["tipo"]),
                'precio' => trim($_POST["precio"]),
                // Convert integer minutes to HH:MM:SS format for the TIME column
                'duracion' => gmdate('H:i:s', $minutes * 60)
            ];

            $mdl   =  $this->model('servicio');
            if($mdl->registrar($datos)){
                header('location:'.BASE_URL.'/servicio/index');
                exit;
            } else {
                die('<b>Error al registrar servicio</b>');
            }
        }else{
            $this->view('servicio/registrar');
        }
    }

    public function delete($id){
        $mdl = $this->model('servicio');
        if ($mdl->eliminar($id)) {
            header('location:'.BASE_URL."/servicio/index");
        } else {
            die('Error al eliminar el servicio.');
        }
    }  

    public function edit($id){
        $mdl = $this->model('servicio');
        $servicio = $mdl->obtenerPorId($id);
        
        if($servicio){
            $this->view('servicio/editar', $servicio);
        } else {
            header('location:'.BASE_URL.'/servicio/index');
        }
    }

    public function update(){
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            $minutes = (int)trim($_POST["duracion"]);
            $datos = [
                'id' => trim($_POST["id"]),
                'descripcion' => trim($_POST["descripcion"]),
                'tipo' => trim($_POST["tipo"]),
                'precio' => trim($_POST["precio"]),
                // Convert integer minutes to HH:MM:SS format for the TIME column
                'duracion' => gmdate('H:i:s', $minutes * 60)
            ];

            $mdl = $this->model('servicio');
            if($mdl->actualizar($datos)){
                header('location:'.BASE_URL.'/servicio/index');
                exit;
            } else {
                // Convert the array to an object to be consistent with the edit() method
                $servicioObject = (object) [
                    'SER_ID' => $datos['id'],
                    'SER_DESCRIPCION' => $datos['descripcion'],
                    'SER_TIPO_SERVICIO' => $datos['tipo'],
                    'SER_PRECIO' => $datos['precio'],
                    'SER_DURACION' => $datos['duracion']
                ];
                $servicioObject->error = 'No se pudo actualizar el servicio. Intente de nuevo.';
                $this->view('servicio/editar', $servicioObject);
            }
        } else {
            header('location:'.BASE_URL.'/servicio/index');
        }
    }
}
