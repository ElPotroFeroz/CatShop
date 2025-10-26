<?php
class Categoria {
    private $id;
    private $nombre;
    private $descripcion;
    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    // Getters y Setters
    public function getId() {
        return $this->id;
    }

    public function getNombre() {
        return $this->nombre;
    }

    public function getDescripcion() {
        return $this->descripcion;
    }
    public function setId($id) {
        $this->id = $id;
    }   

    public function setNombre($nombre) {
        $this->nombre = $this->db->real_escape_string($nombre);
    }

    public function setDescripcion($descripcion) {
        $this->descripcion = $this->db->real_escape_string($descripcion);
    }

    public function getCategorias() {
        $categorias = $this->db->query("SELECT * FROM categorias");
        return $categorias;
    }

}