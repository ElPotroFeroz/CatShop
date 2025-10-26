<div class="carrito-container">
    <h1>Carrito de la compra</h1>
    
    <?php if(isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])) {
        $total = 0;
        $gastos_envio = 4.7;
        foreach($_SESSION['carrito'] as $item) {
            echo "<div class='carrito-item'>";
            echo "<span class='carrito-producto'>Producto: " . $item['nombre'] . "</span>";
            echo "<span class='carrito-precio'>Precio: " . $item['precio'] . "€</span>";
            echo "<span class='carrito-cantidad'>Cantidad: " . $item['cantidad'] . "</span>";
            echo '<a class="descontar" href="index.php?controller=carrito&action=remove&id='.$item['id'].'">Descontar -1</a>';
            echo "</div>";
            $calc = $item['cantidad']*$item['precio'];
            $total += $calc;
        }
        $total += $gastos_envio;
        echo "<div class='carrito-item carrito-envio'>+Gastos de envío: " . $gastos_envio . "€</div>";
        echo "<div class='carrito-item carrito-total'>Total: " . number_format($total, 2) . "€</div>";
        echo '<a class="pedir" href="index.php?controller=pedido&action=pedir&total='.$total.'">Hacer pedido</a>';
    } else {
        echo "<p class='carrito-vacio'>El carrito está vacío</p>";
    }
    ?>
</div>