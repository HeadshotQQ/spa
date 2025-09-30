<?php

class servicio {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function listar() {
        $this->db->query('SELECT * FROM "t_servicio" ORDER BY "SER_ID" DESC');
        return $this->db->resultSet();
    }

    public function registrar($datos) {
        $this->db->query('INSERT INTO "t_servicio"("SER_DESCRIPCION", "SER_TIPO_SERVICIO", "SER_PRECIO", "SER_DURACION") VALUES(:descripcion, :tipo, :precio, :duracion)');
        
        // Bind values
        $this->db->bind(':descripcion', $datos['descripcion']);
        $this->db->bind(':tipo', $datos['tipo']);
        $this->db->bind(':precio', $datos['precio']);
        $this->db->bind(':duracion', $datos['duracion']);
        
        return $this->db->execute();
    }

    public function obtenerPorId($id) {
        $this->db->query('SELECT * FROM "t_servicio" WHERE "SER_ID" = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function actualizar($datos) {
        $this->db->query('UPDATE "t_servicio" SET "SER_DESCRIPCION" = :descripcion, "SER_TIPO_SERVICIO" = :tipo, "SER_PRECIO" = :precio, "SER_DURACION" = :duracion WHERE "SER_ID" = :id');

        // Bind values
        $this->db->bind(':id', $datos['id']);
        $this->db->bind(':descripcion', $datos['descripcion']);
        $this->db->bind(':tipo', $datos['tipo']);
        $this->db->bind(':precio', $datos['precio']);
        $this->db->bind(':duracion', $datos['duracion']);
        
        return $this->db->execute();
    }

    public function eliminar($id) {
        $this->db->query('DELETE FROM "t_servicio" WHERE "SER_ID" = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
?>