<?php
class CategoriaController {

    public function index() {
        require_once '/var/www/html/src/views/header.php';
        require_once '/var/www/html/src/views/categoria/categindex.php';
        require_once '/var/www/html/src/views/footer.php';
    }

    public function listarProd() {
        require_once '/var/www/html/src/views/header.php';
        require_once '/var/www/html/src/views/categoria/listaProd.php';
        require_once '/var/www/html/src/views/footer.php';
    }
   
}