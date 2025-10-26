<?php
class Pedido {
    private $id;
    private $usuario_id;
    private $fecha;
    private $estado;
    private $total;
    private $direccion;
    private $db;

    public function __construct() {
        $this->db = Database::connect();
    } 

    // Getters
    public function getId() {
        return $this->id;
    }

    public function getUsuarioId() {
        return $this->usuario_id;
    }
    public function getFecha() {
        return $this->fecha;
    }

    public function getEstado() {
        return $this->estado;
    }

    public function getTotal() {
        return $this->total;
    }

    public function getDireccion() {
        return $this->direccion;
    }

    // Setters
    public function setId($id) {
        $this->id = $id;
    }

    public function setUsuarioId($usuario_id) {
        $this->usuario_id = $usuario_id;
    }

    public function setFecha($fecha) {
        $this->fecha = $fecha;
    }

    public function setEstado($estado) {
        $this->estado = $estado;
    }

    public function setTotal($total) {
        $this->total = $total;
    }

    public function setDireccion($direccion) {
        $this->direccion = $direccion;
    }

    public function save() {
        $sql = "INSERT INTO pedidos (usuario_id, fecha, total, direccion) VALUES (
            {$this->getUsuarioId()},
            CURDATE(),
            {$this->getTotal()},
            '{$this->getDireccion()}'
        )";

        $save = $this->db->query($sql);

        $result = false;
        if($save) {
            $result = true;
        }
        return $result;
    }

    public function getLastInsertId() {
        return $this->db->insert_id;  // For MySQLi
        // OR
        // return $this->db->lastInsertId();  // For PDO
    }

}