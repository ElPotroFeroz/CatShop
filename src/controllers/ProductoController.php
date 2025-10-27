<?php
class ProductoController {

    public function index() {
        $producto = new Producto();
        $productos = $producto->getAll();

        require_once '/var/www/html/src/views/index.php';
    }

    public function ver() {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $prod = new Producto();
            $prod->setId($id);
            $producto = $prod->getOne();
            require_once '/var/www/html/src/views/header.php';
            require_once '/var/www/html/src/views/producto/ver.php';
            require_once '/var/www/html/src/views/footer.php';
        } else {
            header("Location: index.php?controller=producto&action=index");
        }
    }

    public function getByCategoria() {
        if (isset($_GET['categoria'])) {
            $categoria = $_GET['categoria'];
            $producto = new Producto();
            $producto->setCategoria($categoria);
            $productos = $producto->getAllByCategoria();

            require_once '/var/www/html/src/views/producto/pcategoria.php';
        } else {
            header("Location: index.php?controller=producto&action=index");
        }
    }

    public function verTodos() {
        require_once '/var/www/html/src/views/header.php';
        require_once '/var/www/html/src/views/producto/todos.php';
        require_once '/var/www/html/src/views/footer.php';
    }

    public function gestion() {
        require_once '/var/www/html/src/views/header.php';
        require_once '/var/www/html/src/views/producto/gestion.php';
        require_once '/var/www/html/src/views/footer.php';
    }

    public function viewcrear() {
        require_once '/var/www/html/src/views/header.php';
        require_once '/var/www/html/src/views/producto/crear.php';
        require_once '/var/www/html/src/views/footer.php';
    }

    public function modificar() {
        require_once '/var/www/html/src/views/header.php';
        require_once '/var/www/html/src/views/producto/modificar.php';
        require_once '/var/www/html/src/views/footer.php';
    }

    public function add() {
        if (!empty($_POST)) {
            $producto = new Producto();
            //Introducimos los primeros valores a la instancia
            $producto->setNombre($_POST['nombre']);
            $producto->setDescripcion($_POST['descripcion']);
            $producto->setPrecio($_POST['precio']);
            $producto->setStock($_POST['stock']);
            $producto->setCategoria($_POST['categoria_id']);

            //Validar y mover la imagen 
            $rutaRelativa = null;
            if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
                $archivo = $_FILES['imagen'];
                $tipo = mime_content_type($archivo['tmp_name']);
                $permitidos = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

                if (in_array($tipo, $permitidos) && getimagesize($archivo['tmp_name']) !== false && $archivo['size'] < 2 * 1024 * 1024) {
                    $directorio = __DIR__ . '/../../public/uploads/';
                    $nombreSeguro = uniqid('prod_', true) . '.' . pathinfo($archivo['name'], PATHINFO_EXTENSION);
                    $rutaDestino = $directorio . $nombreSeguro;
                    $rutaRelativa = 'uploads/' . $nombreSeguro;

                    if (!move_uploaded_file($archivo['tmp_name'], $rutaDestino)) {
                        $_SESSION['guardar_prod'] = "img failed";
                        header('Location: index.php?controller=producto&action=gestion');
                        exit();
                    }
                } else {
                    $_SESSION['guardar_prod'] = "img failed";
                    header('Location: index.php?controller=producto&action=gestion');
                    exit();
                }
            }

            $producto->setImagen($rutaRelativa); //Introducir ruta en la instacia
            //Guardar en BBDD
            if($producto->save()) {  
                $_SESSION['guardar_prod'] = "complete";
                header('Location: index.php?controller=producto&action=gestion');
                exit();
            } else {
                $_SESSION['guardar_prod'] = "failed";
                header('Location: index.php?controller=producto&action=gestion');
                exit();
            }
        }
    }

    public function update() {
        if (isset($_POST['id'])) {
            $producto = new Producto();
            $producto->setId($_POST['id']);
            $producto->setNombre($_POST['nombre']);
            $producto->setDescripcion($_POST['descripcion']);
            $producto->setPrecio($_POST['precio']);
            $producto->setStock($_POST['stock']);

            // Obtener la imagen actual desde la base de datos
            $productoExistente = $producto->getOne(); // Debes tener este método en tu modelo
            $imagenActual = $productoExistente->getImagen() ?? null;

            $rutaRelativa = $imagenActual; // Por defecto mantiene la actual

            // Validar y mover la nueva imagen (si se sube una)
            if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
                $archivo = $_FILES['imagen'];
                $tipo = mime_content_type($archivo['tmp_name']);
                $permitidos = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

                if (in_array($tipo, $permitidos) && getimagesize($archivo['tmp_name']) !== false && $archivo['size'] < 2 * 1024 * 1024) {
                    $directorio = __DIR__ . '/../../public/uploads/';
                    $nombreSeguro = uniqid('prod_', true) . '.' . pathinfo($archivo['name'], PATHINFO_EXTENSION);
                    $rutaDestino = $directorio . $nombreSeguro;
                    $rutaRelativa = 'uploads/' . $nombreSeguro;

                    // Mover nueva imagen
                    if (move_uploaded_file($archivo['tmp_name'], $rutaDestino)) {
                        // Eliminar la imagen anterior si existe
                        if ($imagenActual && file_exists(__DIR__ . '/../../public/' . $imagenActual)) {
                            unlink(__DIR__ . '/../../public/' . $imagenActual);
                        }
                    } else {
                        $_SESSION['editar_prod'] = "img failed";
                        header('Location: index.php?controller=producto&action=gestion');
                        exit();
                    }
                } else {
                    $_SESSION['editar_prod'] = "img failed";
                    header('Location: index.php?controller=producto&action=gestion');
                    exit();
                }
            }

            // Actualizar ruta de imagen en la instancia
            $producto->setImagen($rutaRelativa);

            // Guardar los cambios
            if ($producto->update()) { // Debes tener este método en el modelo
                $_SESSION['editar_prod'] = "complete";
            } else {
                $_SESSION['editar_prod'] = "failed";
            }

            header('Location: index.php?controller=producto&action=gestion');
            exit();
        }
    }


    public function buscar() {
        if(isset($_POST['nombre']) && !empty(trim($_POST['nombre']))) {
            $nombre = $_POST['nombre'];
            $product = new Producto();
            $producto = $product->searchByName($nombre);
            if($producto) {
                $_SESSION['buscar_prod'] = "success";
                require_once '/var/www/html/src/views/header.php';
                require_once '/var/www/html/src/views/producto/modificar.php';
                require_once '/var/www/html/src/views/footer.php';
            } else {
                $_SESSION['buscar_prod'] = "failed";
                require_once '/var/www/html/src/views/header.php';
                require_once '/var/www/html/src/views/producto/modificar.php';
                require_once '/var/www/html/src/views/footer.php';
            }
        } else {
            $_SESSION['buscar_prod'] = "failed";
            require_once '/var/www/html/src/views/header.php';
            require_once '/var/www/html/src/views/producto/modificar.php';
            require_once '/var/www/html/src/views/footer.php';
        }
    }

    public function delete() {
        if (isset($_POST['id'])) {
            $id = intval($_POST['id']);
            $producto = new Producto();
            $producto->setId($id);

            // Obtener el producto antes de eliminarlo (para saber si tiene imagen)
            $productoActual = $producto->getOne(); 
            if ($productoActual) {
                // Eliminar imagen si existe
                $imagen = $productoActual->getImagen();
                if (!empty($imagen)) {
                    $rutaImagen = __DIR__ . '/../../public/' . $imagen;
                    if (file_exists($rutaImagen)) {
                        unlink($rutaImagen);
                    }
                }

                // Eliminar el producto de la base de datos
                if ($producto->delete()) {
                    $_SESSION['delete_prod'] = "success";
                } else {
                    $_SESSION['delete_prod'] = "failed";
                }
            } else {
                $_SESSION['delete_prod'] = "not_found";
            }
        } else {
            $_SESSION['delete_prod'] = "failed";
        }

        header('Location: index.php?controller=producto&action=gestion');
        exit();
    }

    
}