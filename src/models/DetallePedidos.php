<?php
class DetallePedidos {
    private $id;
    private $pedido_id;
    private $producto_id;
    private $cantidad;
    private $fecha;
    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }
    
    // Getters
    public function getId() {
        return $this->id;
    }

    public function getPedidoId() {
        return $this->pedido_id;
    }

    public function getProductoId() {
        return $this->producto_id;
    }

    public function getCantidad() {
        return $this->cantidad;
    }

    public function getFecha() {
        return $this->fecha;
    }

    // Setters
    public function setId($id) {
        $this->id = $id;
    }

    public function setPedidoId($pedido_id) {
        $this->pedido_id = $pedido_id;
    }

    public function setProductoId($producto_id) {
        $this->producto_id = $producto_id;
    }

    public function setCantidad($cantidad) {
        $this->cantidad = $cantidad;
    }

    public function setFecha($fecha) {
        $this->fecha = $fecha;
    }

    public function save() {
        $sql = "INSERT INTO detalle_pedidos (pedido_id, producto_id, cantidad) VALUES (
            {$this->getPedidoId()},
            {$this->getProductoId()},
            {$this->getCantidad()}
        )";

        $save = $this->db->query($sql);

        $result = false;
        if($save) {
            $result = true;
        }
        return $result;
    }

}