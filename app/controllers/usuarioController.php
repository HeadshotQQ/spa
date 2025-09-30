<?php
require_once __DIR__ . '/../../config/config.php';

class usuarioController extends Controller {
    
    private $usuarioModel;

    public function __construct() {
        // La verificación de sesión se moverá a cada método que la necesite.
        $this->usuarioModel = $this->model('usuario');
    }

    public function index() {
        $this->verificarSesion(); // Proteger esta ruta
        $datos = $this->usuarioModel->listar();
        $this->view('usuario/index', $datos);
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $datos = [
                'nombre' => trim($_POST['nombre']),
                'apellido' => trim($_POST['apellido']),
                'telefono' => trim($_POST['telefono']),
                'email' => trim($_POST['email']),
                'password' => password_hash(trim($_POST['password']), PASSWORD_DEFAULT),
                'rol' => 'usuario',
            ];

            // Prepara los datos para reenviarlos al formulario si hay un error
            $datosVista = $datos;
            unset($datosVista['password']); // No reenviar la contraseña por seguridad

            if ($this->usuarioModel->verificarEmail($datos['email'])) {
                $datosVista['error'] = 'El correo electrónico ya está registrado.';
                $this->view('usuario/registrar', $datosVista);
                return;
            }

            if ($this->usuarioModel->register($datos)) {
                header('Location: ' . BASE_URL . '/usuario/index');
            } else {
                $datosVista['error'] = 'Algo salió mal al registrar el usuario.';
                $this->view('usuario/registrar', $datosVista);
            }
        } else {
            $this->view('usuario/registrar');
        }
    }

    public function edit($id) {
        $this->verificarSesion(); // Proteger esta ruta
        $usuario = $this->usuarioModel->obtenerPorId($id);
        if ($usuario) {
            $this->view('usuario/editar', $usuario);
        } else {
            header('location:' . BASE_URL . '/usuario/index');
        }
    }

    public function update() {
        $this->verificarSesion(); // Proteger esta ruta
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $datos = [
                'id' => $_POST["id"],
                'nombre' => $_POST["nombre"],
                'apellido' => $_POST["apellido"],
                'rol' => $_POST["rol"],
                'telefono' => $_POST["telefono"],
                'email' => $_POST["email"],
                'password' => !empty($_POST["password"]) ? password_hash($_POST["password"], PASSWORD_DEFAULT) : ''
            ];

            if ($this->usuarioModel->actualizar($datos)) {
                header('location:' . BASE_URL . '/usuario/index');
            } else {
                $datos['error'] = 'No se pudo actualizar el usuario';
                $this->view('usuario/editar', $datos);
            }
        }
    }

    public function delete($id) {
        $this->verificarSesion(); // Proteger esta ruta
        if ($this->usuarioModel->eliminar($id)) {
            header('location:' . BASE_URL . '/usuario/index');
        } else {
            // Manejar error
            header('location:' . BASE_URL . '/usuario/index');
        }
    }
}
?>
