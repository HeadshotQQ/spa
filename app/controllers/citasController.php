<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../core/correoHelper.php';

class citasController extends Controller {

    private $citasModel;

    public function __construct() {
        $this->verificarSesion();
        $this->citasModel = $this->model('citas');
    }

    public function index() {
        // AGREGAR ESTA LÍNEA AL INICIO
        verificarRecordatoriosPendientes();
        
        $datos = $this->citasModel->listar();
        $this->view('citas/index', $datos);
    }

    public function registrar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $datos = [
                'nombre' => trim($_POST['nombre']),
                'id_servicio' => trim($_POST['id_servicio']),
                'id_usuario' => trim($_POST['id_usuario'])
            ];

            if ($this->citasModel->registrar($datos)) {
                header('Location: ' . BASE_URL . '/citas/index');
            } else {
                die('Algo salió mal al registrar la cita.');
            }
        } else {
            $data = [
                'servicios' => $this->citasModel->obtenerServicios(),
                'usuarios' => $this->citasModel->obtenerUsuarios()
            ];
            $this->view('citas/registrar', $data);
        }
    }

    public function edit($id) {
        $cita = $this->citasModel->obtenerPorId($id);
        if ($cita) {
            $data = [
                'cita' => $cita,
                'servicios' => $this->citasModel->obtenerServicios(),
                'usuarios' => $this->citasModel->obtenerUsuarios()
            ];
            $this->view('citas/editar', $data);
        } else {
            header('Location: ' . BASE_URL . '/citas/index');
        }
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $datos = [
                'id' => $_POST['id'],
                'nombre' => trim($_POST['nombre']),
                'id_servicio' => trim($_POST['id_servicio']),
                'id_usuario' => trim($_POST['id_usuario'])
            ];
            if ($this->citasModel->actualizar($datos)) {
                header('Location: ' . BASE_URL . '/citas/index');
            } else {
                die('Algo salió mal al actualizar la cita.');
            }
        }
    }

    public function delete($id) {
        if ($this->citasModel->eliminar($id)) {
            header('Location: ' . BASE_URL . '/citas/index');
        } else {
            die('Algo salió mal al eliminar la cita.');
        }
    }
}
?>
