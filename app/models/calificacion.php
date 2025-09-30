<?php

class calificacion {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function listar() {
        $this->db->query('SELECT * FROM "t_calificacion" ORDER BY "CAL_ID" DESC');
        return $this->db->resultSet();
    }

    public function registrar($datos) {
        $this->db->query('INSERT INTO "t_calificacion"("CAL_CALIFICACION_CLIENTE") VALUES(:calificacion)');
        $this->db->bind(':calificacion', $datos['calificacion']);
        return $this->db->execute();
    }

    public function obtenerPorId($id) {
        $this->db->query('SELECT * FROM "t_calificacion" WHERE "CAL_ID" = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function actualizar($datos) {
        $this->db->query('UPDATE "t_calificacion" SET "CAL_CALIFICACION_CLIENTE" = :calificacion WHERE "CAL_ID" = :id');
        $this->db->bind(':id', $datos['id']);
        $this->db->bind(':calificacion', $datos['calificacion']);
        return $this->db->execute();
    }

    public function eliminar($id) {
        $this->db->query('DELETE FROM "t_calificacion" WHERE "CAL_ID" = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
?>