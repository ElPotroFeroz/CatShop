<?php
    require_once 'autoload.php';
    require_once '/var/www/html/src/config/db.php';
    session_start();

    //Conexion a la BDD
    $db = Database::connect();
    // Obtener parámetros de la URL
$controller = $_GET['controller'] ?? null;
$action = $_GET['action'] ?? null;

// Si hay controlador y acción, ejecutarlos
if ($controller && $action) {
    $controllerClass = ucfirst($controller) . 'Controller';
    
    if (class_exists($controllerClass)) {
        $controllerObj = new $controllerClass();
        
        if (method_exists($controllerObj, $action)) {
            // Ejecutar la acción del controlador (que se encargue de las vistas o redirecciones)
            $controllerObj->$action();
        } else {
            $error = new ErrorController();
            $error->index();
        }
    } else {
        $error = new ErrorController();
        $error->index();
    }
} else {
    require_once '/var/www/html/src/views/header.php';
    require_once '/var/www/html/src/views/inicio.php';
    require_once '/var/www/html/src/views/vproductos.php';
    require_once '/var/www/html/src/views/features.php';
    require_once '/var/www/html/src/views/footer.php';
}


?>
    <script src="assets/script.js"></script>      
</body>
</html>