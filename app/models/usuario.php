<?php

class usuario {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function verificarEmail($email) {
        $this->db->query('SELECT "USU_CORREO_ELECTRONICO" FROM "t_usuario" WHERE "USU_CORREO_ELECTRONICO" = :email');
        $this->db->bind(':email', $email);
        $this->db->execute();
        return $this->db->rowCount() > 0;
    }

    public function register($datos) {
        $this->db->query('INSERT INTO "t_usuario" ("USU_NOMBRE", "USU_APELLIDO", "USU_TELEFONO", "USU_CORREO_ELECTRONICO", "USU_PASSWORD", "USU_ROL") VALUES (:nombre, :apellido, :telefono, :email, :password, :rol)');
        $this->db->bind(':nombre', $datos['nombre']);
        $this->db->bind(':apellido', $datos['apellido']);
        $this->db->bind(':telefono', $datos['telefono']);
        $this->db->bind(':email', $datos['email']);
        $this->db->bind(':password', $datos['password']);
        $this->db->bind(':rol', $datos['rol']);
        return $this->db->execute();
    }

    public function login($email, $password) {
        $this->db->query('SELECT * FROM "t_usuario" WHERE "USU_CORREO_ELECTRONICO" = :email');
        $this->db->bind(':email', $email);
        $row = $this->db->single();
        if ($row && password_verify($password, $row->USU_PASSWORD)) {
            return $row;
        }
        return false;
    }

    public function listar() {
        $this->db->query('SELECT * FROM "t_usuario"');
        return $this->db->resultSet();
    }

    public function listarPorRol($rol) {
        $this->db->query('SELECT * FROM "t_usuario" WHERE "USU_ROL" = :rol ORDER BY "USU_NOMBRE" ASC');
        $this->db->bind(':rol', $rol);
        return $this->db->resultSet();
    }

    public function obtenerPorId($id) {
        $this->db->query('SELECT * FROM "t_usuario" WHERE "USU_ID" = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function actualizar($datos) {
        $query = 'UPDATE "t_usuario" SET "USU_NOMBRE" = :nombre, "USU_APELLIDO" = :apellido, "USU_ROL" = :rol, "USU_TELEFONO" = :telefono, "USU_CORREO_ELECTRONICO" = :email';
        if (!empty($datos['password'])) {
            $query .= ', "USU_PASSWORD" = :password';
        }
        $query .= ' WHERE "USU_ID" = :id';
        
        $this->db->query($query);
        $this->db->bind(':nombre', $datos['nombre']);
        $this->db->bind(':apellido', $datos['apellido']);
        $this->db->bind(':rol', $datos['rol']);
        $this->db->bind(':telefono', $datos['telefono']);
        $this->db->bind(':email', $datos['email']);
        $this->db->bind(':id', $datos['id']);
        if (!empty($datos['password'])) {
            $this->db->bind(':password', $datos['password']);
        }
        return $this->db->execute();
    }

    public function eliminar($id) {
        $this->db->query('DELETE FROM "t_usuario" WHERE "USU_ID" = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
?>
