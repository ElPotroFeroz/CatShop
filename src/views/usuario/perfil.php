<?php

// Si no hay usuario logueado, redirigir al login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
?>

<div class="perfil-container">
    <h2>Perfil de <?php echo htmlspecialchars($user['nombre']); ?></h2>
    <?php 
        if (isset($_SESSION['mensajeActualizar'])) {
            echo '<div class="mensaje-flash">' . htmlspecialchars($_SESSION['mensajeActualizar']) . '</div>';
            unset($_SESSION['mensajeActualizar']); // eliminar para que no aparezca de nuevo
        } 
    ?>
    <form method="post" action="index.php?controller=usuario&action=actualizar">
        <div class="perfil-dato">
            <span>Email:</span>
            <input type="text" name="email" value="<?php echo htmlspecialchars($user['email']); ?>">
        </div>

        <div class="perfil-dato">
            <span>Nombre:</span>
            <input type="text" name="nombre" value="<?php echo htmlspecialchars($user['nombre']); ?>">
        </div>

        <div class="perfil-dato">
            <span>Apellidos:</span>
            <input type="text" name="apellidos" value="<?php echo htmlspecialchars($user['apellidos']); ?>">
        </div>

        <div class="perfil-dato">
            <span>Teléfono:</span>
            <input type="text" name="telefono" value="<?php echo htmlspecialchars($user['telefono']); ?>">
        </div>

        <div class="perfil-dato">
            <span>Dirección:</span>
            <input type="text" name="direccion" value="<?php echo htmlspecialchars($user['direccion']); ?>">
        </div>

        <div class="perfil-dato">
            <span>Rol:</span> <?php echo htmlspecialchars($user['rol']); ?>
        </div>

        <!-- input oculto con el id -->
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($user['id']); ?>">

        <div class="actualizar-user">
            <button type="submit">Actualizar datos</button>     
        </div>
    </form>

    <div class="logout">
        <form method="post" action="index.php?controller=usuario&action=logout">
            <button type="submit">Cerrar sesión</button>
        </form>
        <form method="post" action="index.php?controller=pedido&action=verPedidos">
            <button id="verPed"type="submit">Ver pedidos</button>
        </form>
        <?php
            if(isset($_SESSION['user']) && $_SESSION['user']['rol'] == "admin") {
                echo '<form method="post" action="index.php?controller=producto&action=gestion">';
                echo    '<button id="verPed"type="submit">Gestionar productos</button>';
                echo '</form>';
            }
        ?>
    </div>
</div>