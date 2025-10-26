<div class="categoria-header">
    <h1>Categoría: <?php echo htmlspecialchars($_GET['nombre']) ?></h1>
</div>

<ul class="productos-lista">
    <?php
        $producto = new Producto();
        $id = $_GET['id'];
        $producto->setCategoria($id);
        $productos = $producto->getAllByCategoria();
        
        if ($productos && $productos->num_rows > 0) {
            while($prod = $productos->fetch_assoc()) {
                $nombre = htmlspecialchars($prod['nombre']);
                $precio = number_format($prod['precio'], 2);
                $imagen = htmlspecialchars($prod['imagen']);
                $productoId = $prod['id'];
                
                echo '<li class="producto-item">';
                echo "<a href=\"index.php?controller=producto&action=ver&id=$productoId\" class=\"producto-link\">";
                echo '<div class="product-image-categoria">';
                echo "<img src=\"$imagen\" alt=\"$nombre\">";
                echo '</div>';
                echo '<div class="producto-info">';
                echo "<span class=\"producto-nombre\">$nombre</span>";
                echo "<span class=\"producto-precio\">€$precio</span>";
                echo '</div>';
                echo '</a>';
                echo '</li>';
            }
        } else {
            echo '<p class="no-productos">No hay productos en esta categoría</p>';
        }
    ?>
</ul>