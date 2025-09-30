<?php
require_once __DIR__ . '/../../config/config.php';
class reporteController extends Controller{

    public function index(){
        $this->verificarSesion();
        $mdl   =  $this->model('reporte');
        $datos =  $mdl->listar();
        $this->view('reporte/index', $datos);
    }

    public function register(){
        $this->verificarSesion();
        $servicioModel = $this->model('servicio');
        $usuarioModel = $this->model('usuario');

        $datosVista = [
            'servicios' => $servicioModel->listar(),
            'empleados' => $usuarioModel->listarPorRol('empleado')
        ];

        if($_SERVER["REQUEST_METHOD"] == "POST"){
            $datos = [
                'tipo_de_servicio' => trim($_POST["tipo_de_servicio"]),
                'satisfaccion' => trim($_POST["satisfaccion"]),
                'cantidad_de_servicios' => trim($_POST["cantidad_de_servicios"]),
                'empleado_ofrecio_servicio' => trim($_POST["empleado_ofrecio_servicio"])
            ];

            // Validar que la cantidad sea un número
            if (!is_numeric($datos['cantidad_de_servicios']) || $datos['cantidad_de_servicios'] <= 0) {
                $datosVista['error'] = 'La cantidad de servicios debe ser un número positivo.';
                $this->view('reporte/registrar', $datosVista);
                return;
            }

            $mdl   =  $this->model('reporte');
            if($mdl->registrar($datos)){
                header('location:'.BASE_URL.'/reporte/index');
                exit;
            } else {
                $datosVista['error'] = 'Error al registrar el reporte.';
                $this->view('reporte/registrar', $datosVista);
            }
        }else{
            $this->view('reporte/registrar', $datosVista);
        }
    }

    public function delete($id) {
        $mdl = $this->model('reporte');
        if ($mdl->eliminar($id)) {
            header('location:'.BASE_URL."/reporte/index");
        } else {
            // Manejar el error, tal vez redirigir con un mensaje
            header('location:'.BASE_URL."/reporte/index?error=delete_failed");
        }
    }

    public function edit($id){
        $this->verificarSesion();
        $mdl = $this->model('reporte');
        $reporte = $mdl->obtenerPorId($id);
        
        if($reporte){
            $servicioModel = $this->model('servicio');
            $usuarioModel = $this->model('usuario');
            $datosVista = [
                'reporte' => $reporte,
                'servicios' => $servicioModel->listar(),
                'empleados' => $usuarioModel->listarPorRol('empleado')
            ];
            $this->view('reporte/editar', $datosVista);
        } else {
            header('location:'.BASE_URL.'/reporte/index');
        }
    }

    public function update(){
        $this->verificarSesion();
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            $datos = [
                'id' => trim($_POST["id"]),
                'tipo_de_servicio' => trim($_POST["tipo_de_servicio"]),
                'satisfaccion' => trim($_POST["satisfaccion"]),
                'cantidad_de_servicios' => trim($_POST["cantidad_de_servicios"]),
                'empleado_ofrecio_servicio' => trim($_POST["empleado_ofrecio_servicio"])
            ];

            // Validar que la cantidad sea un número
            if (!is_numeric($datos['cantidad_de_servicios']) || $datos['cantidad_de_servicios'] <= 0) {
                // Si hay error, necesitamos recargar los datos para la vista
                $datos['error'] = 'La cantidad de servicios debe ser un número positivo.';
                $this->edit($datos['id']); // Llama a edit para recargar todo
                return;
            }

            $mdl = $this->model('reporte');
            if($mdl->actualizar($datos)){
                header('location:'.BASE_URL.'/reporte/index');
                exit;
            } else {
                $reporteObject = (object) [
                    'REP_ID' => $datos['id'],
                    'REP_TIPO_SERVICIO' => $datos['tipo_de_servicio'],
                    'REP_SATISFACCION' => $datos['satisfaccion'],
                    'REP_CANTIDAD_SERVICIOS' => $datos['cantidad_de_servicios'],
                    'REP_EMPLEADO_OFRECIO' => $datos['empleado_ofrecio_servicio'],
                    'error' => 'No se pudo actualizar el reporte.'
                ];
                $this->view('reporte/editar', $reporteObject);
            }
        } else {
            header('location:'.BASE_URL.'/reporte/index');
        }
    }
}
