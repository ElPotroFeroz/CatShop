<?php
class CarritoController {
    
    public function index() {
        require_once '/var/www/html/src/views/header.php';
        require_once '/var/www/html/src/views/carrito/verCarrito.php';
        require_once '/var/www/html/src/views/footer.php';
    }

    public function add() {
        if(isset($_GET['id'])) {
            $producto_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);  //Filtrar int
            $product = new Producto();
            $product->setId($producto_id);
            $producto = $product->getOne();
            if (!$producto) {
                // No existe el producto - redirigir 
                header("Location: index.php");
                exit();
            }
        } else {
            header("Location: index.php");
            exit();
        }

        //Iniciar $carrito
        if(isset($_SESSION['carrito'])) {
            $carrito = $_SESSION['carrito'];
        } else {
            $carrito = array();
        }

        //Agregar producto al carrito
        if(array_key_exists($producto_id, $carrito)) {
            $carrito[$producto_id]['cantidad']++;
        } else {
            $carrito[$producto_id] = [
                'id' => $producto_id,
                'nombre' => $producto->getNombre(),
                'precio' => $producto->getPrecio(),
                'cantidad' => 1
            ];
        }

        $_SESSION['carrito'] = $carrito;
        header("Location: index.php?controller=carrito&action=index");
    }

    public function remove() {
        if(isset($_GET['id'])) {
            $producto_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);   //Filtrar int
            //Decrementar producto si existe en el carrito
            if(isset($_SESSION['carrito']) && array_key_exists($producto_id, $_SESSION['carrito'])) {
                $_SESSION['carrito'][$producto_id]['cantidad']--;

                //Eliminar producto del carrito si la cantidad es 0
                if($_SESSION['carrito'][$producto_id]['cantidad'] <= 0) {
                    unset($_SESSION['carrito'][$producto_id]);
                }
                
            }
        }
        header("Location: index.php?controller=carrito&action=index");
    }

    public function delete_all() {
        if(isset($_SESSION['carrito'])) {
            unset($_SESSION['carrito']);
        }
        header("Location: index.php?controller=carrito&action=index");
    }
  
}