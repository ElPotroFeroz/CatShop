<?php
    $productos = new Producto();
    $productos = $productos->getLast6();
?>
<section class="products" id="productos">
        <div class="container">
            <h2 class="section-title">Últimas Novedades</h2>
            <div class="products-grid">
                <?php foreach ($productos as $prod): ?>
                    <div class="product-card">
                        <div class="product-image"><img src="<?= htmlspecialchars($prod['imagen']) ?>" alt="<?= htmlspecialchars($prod['nombre']) ?>" /></div>
                        <div class="product-info">
                            <h3 class="product-title"><?= htmlspecialchars($prod['nombre']) ?></h3>
                            <p class="product-description"></p>
                            <div class="product-price">€<?= number_format($prod['precio'], 2) ?></div>
                            <a href="index.php?controller=producto&action=ver&id=<?= $prod['id'] ?>" class="ver-btn">Ver Producto</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>     
        </div>
    </section>