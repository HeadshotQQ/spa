<?php
// ELIMINA EL REQUIRE_ONCE DE AQUÍ
// require_once __DIR__.'/../../config/config.php';

class Database {
    private $dbh; // Database Handler
    private $stmt; // Statement
    private $error;

    public function __construct() {
        // Configurar la conexión
        $dsn = 'pgsql:host=' . HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME;
        $options = array(
            PDO::ATTR_PERSISTENT => true,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        );

        // Crear instancia de PDO
        try {
            $this->dbh = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            // En lugar de morir, podemos registrar el error o mostrar un mensaje amigable
            die('Error de Conexión: ' . $this->error);
        }
    }

    // Prepara la consulta
    public function query($sql) {
        $this->stmt = $this->dbh->prepare($sql);
    }

    // Vincula los valores
    public function bind($param, $value, $type = null) {
        if (is_null($type)) {
            switch (true) {
                case is_int($value):
                    $type = PDO::PARAM_INT;
                    break;
                case is_bool($value):
                    $type = PDO::PARAM_BOOL;
                    break;
                case is_null($value):
                    $type = PDO::PARAM_NULL;
                    break;
                default:
                    $type = PDO::PARAM_STR;
            }
        }
        $this->stmt->bindValue($param, $value, $type);
    }

    // Ejecuta la consulta preparada
    public function execute() {
        return $this->stmt->execute();
    }

    // Obtener todos los resultados como un array de objetos
    public function resultSet() {
        $this->execute();
        return $this->stmt->fetchAll(PDO::FETCH_OBJ);
    }


    // Obtener un único resultado como un objeto
    public function single() {
        $this->execute();
        return $this->stmt->fetch(PDO::FETCH_OBJ);
    }

    // Obtener el número de filas afectadas
    public function rowCount() {
        return $this->stmt->rowCount();
    }
}
// PRODUCTOS: ID, NOMBRE , PRECIO
// USUARIOS:  ID , NOMBRES , CORREO, PASSWORD, ROL

// productosController.php
// productos
// productos