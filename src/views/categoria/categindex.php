<h1>Categorías</h1>
<ul>
    <?php
        $categorias = new Categoria();
        $listaCategorias = $categorias->getCategorias();
        while($cat = $listaCategorias->fetch_object()) {
            echo "<li>{$cat->nombre} - {$cat->descripcion}</li>";
        }
    ?>
</ul>