<?php
class Producto {
    private $id;
    private $nombre;
    private $descripcion;
    private $precio;
    private $categoria;
    private $stock;
    private $imagen;
    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    // Getters
    public function getId() {
        return $this->id;
    }
    public function getNombre() {
        return $this->nombre;
    }
    public function getDescripcion() {
        return $this->descripcion;
    }
    public function getPrecio() {
        return $this->precio;
    }
    public function getCategoria() {
        return $this->categoria;
    }
    public function getStock() {
        return $this->stock;
    }
    public function getImagen() {
        return $this->imagen;
    }

    // Setters
    public function setId($id) {
        $this->id = $id;
    }
    public function setNombre($nombre) {
        $this->nombre = $this->db->real_escape_string($nombre);
    }
    public function setDescripcion($descripcion) {
        $this->descripcion = $this->db->real_escape_string($descripcion);
    }
    public function setPrecio($precio) {
        $this->precio = $this->db->real_escape_string($precio);
    }
    public function setCategoria($categoria) {
        $this->categoria = $this->db->real_escape_string($categoria);
    }
    public function setStock($stock) {
        $this->stock = $this->db->real_escape_string($stock);
    }
    public function setImagen($imagen) {
        $this->imagen = $this->db->real_escape_string($imagen);
    }

    public function getAll() {
        $productos = $this->db->query("SELECT * FROM productos");
        return $productos;
    }

    public function getLast6() {
        $productos = $this->db->query("SELECT * FROM productos ORDER BY id DESC LIMIT 6");
        return $productos;
    }

    public function getOne() {
        $sql = "SELECT p.*, c.nombre AS categoria 
                FROM productos p
                INNER JOIN categorias c ON p.categoria_id = c.id
                WHERE p.id = {$this->getId()}";

        $result = $this->db->query($sql);
        $data = $result->fetch_object(); // stdClass

        if($data) {
            $this->id = $data->id;
            $this->nombre = $data->nombre;
            $this->precio = (float) str_replace(',', '.', $data->precio);
            $this->imagen = $data->imagen;
            $this->categoria = $data->categoria;
            $this->descripcion = $data->descripcion;
            $this->stock = $data->stock;

            return $this;
        }
        return false;
    }

    public function getAllByCategoria() {
        $productos = $this->db->query("SELECT * FROM productos WHERE categoria_id = '{$this->getCategoria()}'");
        return $productos;
    }

    public function save() {
        $sql = "INSERT INTO productos (nombre, descripcion, precio, stock, imagen, categoria_id)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ssdssi", 
            $this->nombre,
            $this->descripcion,
            $this->precio,
            $this->stock,
            $this->imagen,
            $this->categoria
        );
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function searchByName($searchName) {
        $stmt = $this->db->prepare("SELECT * FROM productos WHERE nombre LIKE ? LIMIT 1");
        $like = "%$searchName%";
        $stmt->bind_param("s", $like);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc(); //Devuelve array, no objeto MySQLi
    }

    public function update() {
        $db = $this->db;
        $sql = "UPDATE productos SET 
                    nombre = '{$this->getNombre()}',
                    descripcion = '{$this->getDescripcion()}',
                    precio = '{$this->getPrecio()}',
                    stock = '{$this->getStock()}',
                    imagen = " . ($this->getImagen() ? "'{$this->getImagen()}'" : "NULL") . "
                WHERE id = {$this->getId()}";
        return $db->query($sql);
    }

    public function delete() {
        $sql = "DELETE FROM productos WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $this->id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

}