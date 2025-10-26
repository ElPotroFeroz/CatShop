<?php
class Database{
    public static function connect(){
        $db = new mysqli('mysql-db', 'root', 'alumnoalumno', 'proyectotienda', 3306);
        if ($db->connect_error) {
            die("Connection failed: " . $db->connect_error);
        }
        $db->set_charset("utf8");
        return $db;
    }
}