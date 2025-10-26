<div id="gestionProductos">
    <h3>Gestionar productos</h3>
    <?php if (isset($_SESSION['guardar_prod'])): ?>
        <?php if ($_SESSION['guardar_prod'] == 'complete'): ?>
            <strong class="alert_green">Producto guardado correctamente.</strong>
        <?php elseif ($_SESSION['guardar_prod'] == 'img failed'): ?>
            <strong class="alert_red">Hubo un error con la imagen.</strong>
        <?php elseif ($_SESSION['guardar_prod'] == 'failed'): ?>
            <strong class="alert_red">Error al guardar el producto.</strong>
        <?php endif; ?>
        <?php unset($_SESSION['guardar_prod']); //elimina el mensaje después de mostrarlo ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['editar_prod'])): ?>
             <?php if ($_SESSION['editar_prod'] == 'complete'): ?>
                 <strong class="alert_green">Producto editado correctamente.</strong>
             <?php elseif ($_SESSION['editar_prod'] == 'failed'): ?>
                 <strong class="alert_red">Error al editar el producto.</strong>
            <?php endif; ?>
        <?php unset($_SESSION['editar_prod']); //elimina el mensaje después de mostrarlo ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['delete_prod'])): ?>
             <?php if ($_SESSION['delete_prod'] == 'success'): ?>
                 <strong class="alert_green">Producto borrado correctamente.</strong>
             <?php elseif ($_SESSION['delete_prod'] == 'failed'): ?>
                 <strong class="alert_red">Error al borrar el producto.</strong>
            <?php endif; ?>
        <?php unset($_SESSION['delete_prod']); //elimina el mensaje después de mostrarlo ?>
    <?php endif; ?>
    <a href="index.php?controller=producto&action=viewcrear">Crear producto</a>
    <a href="index.php?controller=producto&action=modificar">Buscar/Modificar</a>
</div>