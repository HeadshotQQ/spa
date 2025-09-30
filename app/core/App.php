<?php
class App {
    protected $controller = 'homeController';
    protected $method = 'index';
    protected $params = [];

    public function __construct() {
        $url = $this->parseUrl();

        // 1. Controlador
        if (isset($url[0]) && file_exists('../app/controllers/' . $url[0] . 'Controller.php')) {
            $this->controller = $url[0] . 'Controller';
            unset($url[0]);
        }
        require_once '../app/controllers/' . $this->controller . '.php';
        $this->controller = new $this->controller;

        // 2. Método
        if (isset($url[1]) && method_exists($this->controller, $url[1])) {
            $this->method = $url[1];
            unset($url[1]);
        }

        // 3. Parámetros
        $this->params = $url ? array_values($url) : [];

        // --- ESTA ES LA PARTE NUEVA Y CRÍTICA ---
        // 4. Verificación de parámetros antes de llamar al método
        $reflection = new ReflectionMethod($this->controller, $this->method);
        $requiredParams = $reflection->getNumberOfRequiredParameters();

        if (count($this->params) < $requiredParams) {
            // Si faltan parámetros, no se puede llamar al método.
            // Redirigimos a la página de inicio del controlador o a la home general.
            if (method_exists($this->controller, 'index')) {
                header('Location: ' . BASE_URL . '/' . str_replace('Controller', '', get_class($this->controller)) . '/index');
            } else {
                header('Location: ' . BASE_URL);
            }
            exit;
        }
        // --- FIN DE LA PARTE NUEVA ---

        // 5. Llamar al método con sus parámetros
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    public function parseUrl() {
        if (isset($_GET['url'])) {
            return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }
        return [];
    }
}
?>