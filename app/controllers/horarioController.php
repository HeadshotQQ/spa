<?php
require_once __DIR__ . '/../../config/config.php';

class horarioController extends Controller {
    public function delete($id) {
    $mdl = $this->model('horario');
    if ($mdl->eliminar($id)) {
        // Opcional: agregar mensaje de éxito a la sesión
    } else {
        // Opcional: agregar mensaje de error a la sesión
    }
    header('Location: ' . BASE_URL . '/horario/index');
    exit;
    }

    public function edit($id) {
        $mdl = $this->model('horario');
        $horario = $mdl->obtenerPorId($id);
        if ($horario) {
            $this->view('horario/editar', $horario);
        } else {
            header('Location: ' . BASE_URL . '/horario/index');
        }
    }

    public function update() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $datos = [
                'id' => trim($_POST["id"]),
                'hora_entrada' => trim($_POST["hora_entrada"]),
                'hora_salida' => trim($_POST["hora_salida"])
            ];

            $mdl = $this->model('horario');
            if ($mdl->actualizar($datos)) {
                // Opcional: agregar mensaje de éxito
            } else {
                // Opcional: agregar mensaje de error
            }
            header('Location: ' . BASE_URL . '/horario/index');
            exit;
        }
    }
    public function register() {
        $this->verificarSesion();
        $usuarioModel = $this->model('usuario');
        $empleados = $usuarioModel->listarPorRol('empleado'); // Obtener solo usuarios con rol 'empleado'

        // Preparar los datos que la vista siempre necesitará
        $datosVista = ['empleados' => $empleados];

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $dia = $_POST["dia"] ?? '';
            $hora_entrada = $_POST["hora_entrada"] ?? '';
            $hora_salida = $_POST["hora_salida"] ?? '';
            $empleado = $_POST["empleado"] ?? '';
            
            if(empty($dia) || empty($hora_entrada) || empty($hora_salida) || empty($empleado)){
                $datosVista['error'] = 'Todos los campos son requeridos';
                $this->view('horario/registrar', $datosVista);
                return;
            }

            if($hora_entrada >= $hora_salida){
                $datosVista['error'] = 'La hora de entrada debe ser menor a la hora de salida';
                $this->view('horario/registrar', $datosVista);
                return;
            }

            $mdl = $this->model('horario');
            $datos = [
                'dia' => $dia, 'hora_entrada' => $hora_entrada, 'hora_salida' => $hora_salida, 'empleado' => $empleado
            ];

            if ($mdl->registrar($datos)) {
                header('Location: ' . BASE_URL . '/horario/index?exito=1');
                // Mejor aún, redirigir para evitar reenvío de formulario
                // header('Location: ' . BASE_URL . '/horario/index');
            } else {
                $datosVista['error'] = 'Error al registrar horario';
                $this->view('horario/registrar', $datosVista);
            }
        } else {
            // Pasar los empleados a la vista cuando se carga por primera vez
            $this->view('horario/registrar', $datosVista);
        }
    }
    public function __construct() {
        // No es necesario llamar a iniciarSesion() aquí si verificarSesion() ya lo hace.
        // $this->iniciarSesion();
    }

    public function index() {
        $this->verificarSesion();
        if (isset($_SESSION['usuario_logueado'])) {
            $mdl = $this->model('horario');
            $datos = $mdl->listar();
            $this->view('horario/index', $datos);
        } else {
            header('Location: '.BASE_URL.'/home/login');
            exit();
        }
    }

    public function login() {
        if (isset($_SESSION['usuario_logueado'])) {
            header('Location: '.BASE_URL.'/home/index');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                $this->view('home/login', ['error' => 'Debes ingresar email y contraseña']);
                return;
            }

            $mdl = $this->model('usuario');
            $usuario = $mdl->verificarLogin($email, $password);

            if ($usuario) {
                $_SESSION['usuario_logueado'] = $usuario;
                header('Location: '.BASE_URL.'/home/index');
                exit();
            } else {
                $this->view('home/login', ['error' => 'Usuario o contraseña incorrectos']);
            }
        } else {
            $this->view('home/login');
        }
    }

    public function logout() {
        session_destroy();
        header('Location: '.BASE_URL.'/home/login');
        exit();
    }

    private function iniciarSesion() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }
}
