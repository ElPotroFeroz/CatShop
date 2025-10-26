<div class="container">
        <div class="product-detail">
            <div class="product-image-container">
                <img src="<?= htmlspecialchars($producto->getImagen()) ?>" 
                     alt="<?= htmlspecialchars($producto->getNombre()) ?>">
            </div>

            <div class="product-info">
                <h1 class="product-name"><?= htmlspecialchars($producto->getNombre()) ?></h1>

                <?php if (!empty($producto->getCategoria())): ?>
                    <span class="product-category"><?= htmlspecialchars($producto->getCategoria()) ?></span>
                <?php endif; ?>

                <?php if (!empty($producto->getDescripcion())): ?>
                    <p class="product-description"><?= nl2br(htmlspecialchars($producto->getDescripcion())) ?></p>
                <?php else: ?>
                    <p class="product-description">Este producto no tiene descripción disponible.</p>
                <?php endif; ?>

                <div class="product-price">€<?= number_format($producto->getPrecio(), 2) ?></div>

                <div class="product-stock">
                    <strong>Disponibilidad:</strong>
                    <?php
                        $stock = $producto->getStock() ? intval($producto->getStock()) : 0;
                        if ($stock > 10) {
                            echo '<span class="stock-available">En stock (' . $stock . ' unidades)</span>';
                        } elseif ($stock > 0) {
                            echo '<span class="stock-low">Últimas unidades (' . $stock . ' disponibles)</span>';
                        } else {
                            echo '<span class="stock-unavailable">Agotado</span>';
                        }
                    ?>
                </div>

                <div class="product-actions">
                    <?php if ($producto->getStock() > 0): ?>
                        <form action="index.php?controller=carrito&action=add&id=<?= $producto->getId() ?>" method="post">
                            <button class="btn btn-primary" 
                                    onclick="addToCart('<?= htmlspecialchars($producto->getNombre()) ?>', <?= $producto->getPrecio() ?>)">
                                Añadir al Carrito
                            </button>
                        </form>
                    <?php else: ?>
                        <button class="btn btn-primary" disabled>
                            No Disponible
                        </button>
                    <?php endif; ?>
                    
                    <a href="index.php#productos" class="btn btn-secondary">Volver</a>
                </div>
            </div>
        </div>
    </div>