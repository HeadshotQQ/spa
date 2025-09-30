<?php

class citas {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function listar() {
        $this->db->query('SELECT c."CIT_ID", c."CIT_NOMBRE", s."SER_TIPO_SERVICIO", u."USU_NOMBRE" as "NOMBRE_USUARIO"
                         FROM "t_cita" c
                         JOIN "t_servicio" s ON c."CIT_ID_SERVICIO" = s."SER_ID"
                         JOIN "t_usuario" u ON c."CIT_USU_ID" = u."USU_ID"
                         ORDER BY c."CIT_ID" DESC');
        return $this->db->resultSet();
    }

    public function registrar($datos) {
        $this->db->query('INSERT INTO "t_cita" ("CIT_NOMBRE", "CIT_ID_SERVICIO", "CIT_USU_ID") VALUES (:nombre, :id_servicio, :id_usuario)');
        $this->db->bind(':nombre', $datos['nombre']);
        $this->db->bind(':id_servicio', $datos['id_servicio']);
        $this->db->bind(':id_usuario', $datos['id_usuario']);
        return $this->db->execute();
    }

    public function obtenerPorId($id) {
        $this->db->query('SELECT * FROM "t_cita" WHERE "CIT_ID" = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function actualizar($datos) {
        $this->db->query('UPDATE "t_cita" SET "CIT_NOMBRE" = :nombre, "CIT_ID_SERVICIO" = :id_servicio, "CIT_USU_ID" = :id_usuario WHERE "CIT_ID" = :id');
        $this->db->bind(':id', $datos['id']);
        $this->db->bind(':nombre', $datos['nombre']);
        $this->db->bind(':id_servicio', $datos['id_servicio']);
        $this->db->bind(':id_usuario', $datos['id_usuario']);
        return $this->db->execute();
    }

    public function eliminar($id) {
        $this->db->query('DELETE FROM "t_cita" WHERE "CIT_ID" = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    // Métodos para obtener datos para los dropdowns
    public function obtenerServicios() {
        $this->db->query('SELECT "SER_ID", "SER_TIPO_SERVICIO" FROM "t_servicio"');
        return $this->db->resultSet();
    }

    public function obtenerUsuarios() {
        $this->db->query('SELECT "USU_ID", "USU_NOMBRE" FROM "t_usuario"');
        return $this->db->resultSet();
    }
}
?>