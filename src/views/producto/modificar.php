<div id="divmodificar">
    <form action="index.php?controller=producto&action=buscar" method="POST">
        <label for="nombre">Buscar producto por nombre</label>
        <input type="text" id="nombre" name="nombre" required>      
        <input type="submit" value="Buscar">
    </form>

    <?php   
        if(isset($producto) && $_SESSION['buscar_prod'] == "success"): ?>
           <form method="post" action="index.php?controller=producto&action=update" enctype="multipart/form-data">
                <div class="perfil-dato">
                    <span>Nombre</span>
                    <input type="text" name="nombre" value="<?php echo htmlspecialchars($producto['nombre']); ?>">
                </div>
                <div class="perfil-dato">
                    <span>Descripción:</span>
                    <textarea name="descripcion"><?php echo htmlspecialchars($producto['descripcion']); ?></textarea>
                </div>
                <div class="perfil-dato">
                    <span>Precio:</span>
                    <input type="number" name="precio" value="<?php echo htmlspecialchars($producto['precio']); ?>">
                </div>
                <div class="perfil-dato">
                    <span>Stock:</span>
                    <input type="number" name="stock" value="<?php echo htmlspecialchars($producto['stock']); ?>">
                </div>
                <div class="perfil-dato">
                    <span>Imagen:</span>
                    <input type="file" name="imagen">
                </div> 
                <!-- input oculto con el id -->
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($producto['id']); ?>">
         
                    <button type="submit" class="btn-update">Actualizar datos</button>     
            </form>
            <form method="post" action="index.php?controller=producto&action=delete">
            <!-- input oculto con el id -->
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($producto['id']); ?>">
                
                    <button type="submit" class="btn-delete">Borrar producto</button>     
                
            </form>
            <?php unset($_SESSION['buscar_prod']); ?>
        <?php elseif(isset($_SESSION['buscar_prod']) && $_SESSION['buscar_prod'] == "failed"): ?>
            <strong class="alert_red">No se encontró el producto.</strong>
            <?php unset($_SESSION['buscar_prod']); ?>
        <?php endif; ?>
</div>