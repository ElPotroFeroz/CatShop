<?php
class Usuario {
    
    private $id;
    private $nombre;
    private $apellidos;
    private $rol;
    private $direccion;
    private $telefono;
    private $email;
    private $password;
    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    // Getters y Setters
    public function getId() {
        return $this->id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function getNombre() {
        return $this->nombre;
    }

    public function setNombre($nombre) {
        $this->nombre = $this->db->real_escape_string($nombre);
    }

    public function getApellidos() {
        return $this->apellidos;
    }

    public function setApellidos($apellidos) {
        $this->apellidos = $this->db->real_escape_string($apellidos);
    }

    public function getEmail() {
        return $this->email;
    }

    public function setEmail($email) {
        $this->email = $this->db->real_escape_string($email);
    }

    public function getTelefono() {
        return $this->telefono;
    }

    public function setTelefono($telefono) {
        $this->telefono = $this->db->real_escape_string($telefono);
    }

    public function getPassword() {
        return $this->password;
    }

    public function setPassword($password) {
        $this->password = password_hash($this->db->real_escape_string($password), PASSWORD_BCRYPT, ['cost' => 4]);
    }

    public function getRol() {
        return $this->rol;
    }

    public function setRol($rol) {
        $this->rol = $rol;
    }

    public function getDireccion() {
        return $this->direccion;
    }

    public function setDireccion($direccion) {
        $this->direccion = $this->db->real_escape_string($direccion);
    }

    // Métodos para interactuar con la base de datos
    public function save() {
        $sql = "INSERT INTO usuarios (nombre, apellidos, email, password, direccion, telefono, rol) VALUES (
                '{$this->getNombre()}',
                '{$this->getApellidos()}',
                '{$this->getEmail()}',
                '{$this->getPassword()}',
                '{$this->getDireccion()}',
                '{$this->getTelefono()}',
                'user'
            )";
        $save = $this->db->query($sql);

        return $save ? true : false;
    }       

    public function login($email, $password) {
        $resultado = false;
        $password = trim($password);
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }
        //Consulta a la BBDD
        $sql = "SELECT * from usuarios where email = '$email';";
        $login = $this->db->query($sql);

        if($login && $login->num_rows == 1) {
            //Extraer usuario como obj
            $usuario = $login->fetch_object();

            //Vericar la contraseña encryptada
            $verify = password_verify($password, $usuario->password);
            
            if($verify) {
                $resultado = $usuario;
            }

        }

        return $resultado;
    }

    public function update($email, $nombre, $apellidos, $telefono, $direccion, $id) {
        $resultado = false;

        // Escapar los valores para que no rompan la consulta
        $email     = $this->db->real_escape_string($email);
        $nombre    = $this->db->real_escape_string($nombre);
        $apellidos = $this->db->real_escape_string($apellidos);
        $telefono  = $this->db->real_escape_string($telefono);
        $direccion = $this->db->real_escape_string($direccion);
        $id        = (int)$id; // Aseguramos que sea entero

        // Preparar la consulta SQL
        $sql = "UPDATE usuarios 
                SET email = '$email', 
                    nombre = '$nombre', 
                    apellidos = '$apellidos', 
                    telefono = '$telefono', 
                    direccion = '$direccion' 
                WHERE id = $id";

        //Ejecutar la consulta
        $update = $this->db->query($sql);

        if($update) {
            $resultado = true;
        }
        
        return $resultado;
    }

}