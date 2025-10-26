<?php

    $pedidos = [];
    while ($row = $result->fetch_assoc()) {
        $pedido_id = $row['pedido_id'];
        if (!isset($pedidos[$pedido_id])) {
            $pedidos[$pedido_id] = [
                'fecha' => $row['fecha'],
                'estado' => $row['estado'],
                'total' => $row['total'],  // total del pedido
                'direccion' => $row['direccion'],
                'productos' => []
            ];
        }
        $pedidos[$pedido_id]['productos'][] = [
            'detalle_id' => $row['detalle_id'],
            'producto_id' => $row['producto_id'],
            'nombre' => $row['producto_nombre'],
            'cantidad' => $row['cantidad']
        ];
    }

?>
<div id="pedidos-container">
    <?php
        $counter = 1;
        foreach ($pedidos as $pedido_id => $pedido) {
            echo "<div class='pedido'>";
            echo "<h3>Pedido #$counter</h3>";
            $fecha_formateada = date("Y-m-d", strtotime($pedido['fecha']));
            echo "<p><strong>Fecha:</strong> $fecha_formateada</p>";
            echo "<p><strong>Estado:</strong> {$pedido['estado']}</p>";
            echo "<p><strong>Total:</strong> {$pedido['total']} €</p>";
            echo "<p><strong>Dirección:</strong> {$pedido['direccion']}</p>";
            $counter++;
            echo "<h4>Productos:</h4>";
            echo "<ul>";
            foreach ($pedido['productos'] as $producto) {
                echo "<li>{$producto['nombre']} - Cantidad: {$producto['cantidad']}</li>";
            }
            echo "</ul>";
            echo "</div><hr>";
        }
    ?>
</div>
