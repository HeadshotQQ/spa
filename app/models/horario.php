<?php

class horario {
    private $db;

    function __construct() {
        $this->db = new Database();
    }

    public function listar() {
        $this->db->query('
            SELECT 
                h."HOR_ID", 
                h."HOR_DIA", 
                h."HOR_ENTRADA", 
                h."HOR_SALIDA", 
                (u."USU_NOMBRE" || \' \' || u."USU_APELLIDO") AS "nombre_empleado"
            FROM "t_horario" h
            JOIN "t_usuario" u ON h."HOR_EMPLEADO" = u."USU_ID"
            ORDER BY h."HOR_ID" DESC');
        return $this->db->resultSet();
    }

    public function registrar($datos) {
        $this->db->query('INSERT INTO "t_horario"("HOR_DIA", "HOR_ENTRADA", "HOR_SALIDA", "HOR_EMPLEADO") VALUES(:dia, :hora_entrada, :hora_salida, :empleado)');

        $this->db->bind(':dia', $datos['dia']);
        $this->db->bind(':hora_entrada', $datos['hora_entrada']);
        $this->db->bind(':hora_salida', $datos['hora_salida']);
        $this->db->bind(':empleado', $datos['empleado']);
 
        return $this->db->execute();
    }

    public function eliminar($id) {
        $this->db->query('DELETE FROM "t_horario" WHERE "HOR_ID" = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function obtenerPorId($id) {
        $this->db->query('SELECT * FROM "t_horario" WHERE "HOR_ID" = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function actualizar($datos) {
        $this->db->query('UPDATE "t_horario" SET "HOR_ENTRADA" = :hora_entrada, "HOR_SALIDA" = :hora_salida WHERE "HOR_ID" = :id');

        $this->db->bind(':id', $datos['id']);
        $this->db->bind(':hora_entrada', $datos['hora_entrada']);
        $this->db->bind(':hora_salida', $datos['hora_salida']);
 
        return $this->db->execute();
    }
}
