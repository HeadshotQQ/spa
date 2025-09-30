<?php

class reporte {
    private $db;

    function __construct() {
        $this->db = new Database();
    }

    public function listar() {
        $this->db->query('SELECT * FROM "t_reporte" ORDER BY "REP_ID" DESC');
        return $this->db->resultSet();
    }

    public function registrar($datos) {
        $this->db->query('INSERT INTO "t_reporte"("REP_TIPO_SERVICIO", "REP_SATISFACCION", "REP_CANTIDAD_SERVICIOS", "REP_EMPLEADO_OFRECIO") VALUES(:tipo_servicio, :satisfaccion, :cantidad, :empleado)');
        
        $this->db->bind(':tipo_servicio', $datos['tipo_de_servicio']);
        $this->db->bind(':satisfaccion', $datos['satisfaccion']);
        $this->db->bind(':cantidad', $datos['cantidad_de_servicios']);
        $this->db->bind(':empleado', $datos['empleado_ofrecio_servicio']);

        return $this->db->execute();
    }

    public function eliminar($id) {
        $this->db->query('DELETE FROM "t_reporte" WHERE "REP_ID" = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function obtenerPorId($id) {
        $this->db->query('SELECT * FROM "t_reporte" WHERE "REP_ID" = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function actualizar($datos) {
        $this->db->query('UPDATE "t_reporte" SET "REP_TIPO_SERVICIO" = :tipo_servicio, "REP_SATISFACCION" = :satisfaccion, "REP_CANTIDAD_SERVICIOS" = :cantidad, "REP_EMPLEADO_OFRECIO" = :empleado WHERE "REP_ID" = :id');

        $this->db->bind(':id', $datos['id']);
        $this->db->bind(':tipo_servicio', $datos['tipo_de_servicio']);
        $this->db->bind(':satisfaccion', $datos['satisfaccion']);
        $this->db->bind(':cantidad', $datos['cantidad_de_servicios']);
        $this->db->bind(':empleado', $datos['empleado_ofrecio_servicio']);

        return $this->db->execute();
    }
}
