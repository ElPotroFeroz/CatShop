<?php
class PedidoController {
    
    public function prueba() {
        echo "Controlador Pedido, Acción prueba";
    }

    public function pedir() {
        if(!isset($_SESSION['user'])) {
            header("Location: index.php?controller=usuario&action=login");
        } else {
            $total = $_GET['total'] ?? 0;
            $pedido = new Pedido();
            $user_id = $_SESSION['user']['id'];
            $direccion = $_SESSION['user']['direccion'];
            $pedido->setDireccion($direccion);
            $pedido->setUsuarioId($user_id);
            $pedido->setTotal($total);
            if($pedido->save()) {
                $lastId = $pedido->getLastInsertId();
                $pedido->setId($lastId);
                //Guardar Pedidos_detalles            
                foreach($_SESSION['carrito'] as $item) {
                    $detalle = new DetallePedidos();
                    $detalle->setPedidoId($pedido->getId());
                    $detalle->setProductoId($item['id']);
                    $detalle->setCantidad($item['cantidad']);
                    $detalle->save();
                }
                //Vaciar carrito
                unset($_SESSION['carrito']);
                header("Location: index.php?controller=pedido&action=confirmado");
            } else {
                echo "Ha habido un error con el pedido";
            }            
        }
    }

    public function confirmado() {
        require_once '/var/www/html/src/views/header.php';
        require_once '/var/www/html/src/views/pedido/confirmado.php';
        require_once '/var/www/html/src/views/footer.php';
    }

    public function verPedidos() {
        $usuario_id = $_SESSION['user']['id'];
        $db = Database::connect();
        $sql = "
            SELECT 
                p.id AS pedido_id,
                p.fecha,
                p.estado,
                p.total,        -- total del pedido
                p.direccion,
                dp.id AS detalle_id,
                dp.cantidad,
                pr.id AS producto_id,
                pr.nombre AS producto_nombre
            FROM pedidos p
            JOIN detalle_pedidos dp ON dp.pedido_id = p.id
            JOIN productos pr ON pr.id = dp.producto_id
            WHERE p.usuario_id = ?
            ORDER BY p.id, dp.id
            ";

        $stmt = $db->prepare($sql);
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();
        $result = $stmt->get_result();

        require_once '/var/www/html/src/views/header.php';
        require_once '/var/www/html/src/views/pedido/verPedidos.php';
        require_once '/var/www/html/src/views/footer.php';
    }
      
}