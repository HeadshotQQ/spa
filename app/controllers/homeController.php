<?php
// Eliminamos el require_once, ya que el index.php principal debería encargarse de ello.

class homeController extends Controller {

    private $usuarioModel;

    public function __construct() {
        $this->iniciarSesion(); // Nos aseguramos de que la sesión siempre esté iniciada.
        $this->usuarioModel = $this->model('usuario');
    }

    /**
     * Muestra la página de bienvenida o redirige al usuario si ya está logueado.
     */
    public function index() {
        if ($this->estaLogueado()) {
            // Si ya está logueado, lo mandamos a su panel correspondiente.
            $this->redirigirPorRol();
        } else {
            // Si no está logueado, le mostramos la página de bienvenida.
            $this->view('home/index');
        }
    }

    public function login() {
        // Si el usuario ya está logueado, no debe ver la página de login.
        if ($this->estaLogueado()) {
            $this->redirigirPorRol();
        }

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $email = trim($_POST["email"]);
            $password = trim($_POST["password"]);

            $usuarioLogueado = $this->usuarioModel->login($email, $password);

            if ($usuarioLogueado) {
                $this->crearSesionUsuario($usuarioLogueado);
                $this->redirigirPorRol();
            } else {
                $datos = [
                    'error' => 'Correo electrónico o contraseña incorrectos.',
                    'email' => $email
                ];
                $this->view('home/login', $datos);
            }
        } else {
            // Muestra el formulario de login.
            $this->view('home/login');
        }
    }

    public function logout() {
        session_destroy();
        header('location:' . BASE_URL . '/home/login');
        exit;
    }

    // --- MÉTODOS PRIVADOS DE AYUDA ---

    private function crearSesionUsuario($usuario) {
        // Regenera el ID de sesión para evitar ataques de fijación de sesión.
        session_regenerate_id(true);
        
        // CORREGIDO: Se añade la variable que faltaba.
        $_SESSION['usuario_logueado'] = true; 
        $_SESSION['user_id'] = $usuario->USU_ID;
        $_SESSION['user_email'] = $usuario->USU_CORREO_ELECTRONICO;
        $_SESSION['user_name'] = $usuario->USU_NOMBRE;
        $_SESSION['user_rol'] = $usuario->USU_ROL;
    }

    private function estaLogueado() {
        return isset($_SESSION['usuario_logueado']) && $_SESSION['usuario_logueado'] === true;
    }

    private function iniciarSesion() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function redirigirPorRol() {
        $rol = $_SESSION['user_rol'] ?? 'default';
        
        if ($rol == 'admin') {
            header('location:' . BASE_URL . '/admin/index');
        } elseif ($rol == 'cliente' || $rol == 'usuario') {
            header('location:' . BASE_URL . '/cliente/index');
        } else {
            // Si el rol es desconocido o no está definido, lo deslogueamos.
            $this->logout();
        }
        exit;
    }
}
?>
