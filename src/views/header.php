<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="assets/img/icono.jpg" type="image/jpg">
    <title>ShopCat - Tu Tienda de Michis</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <?php
        // Si no existe el tiempo de inicio, lo guardamos
        if(isset($_SESSION['user'])) {
            if (!isset($_SESSION['user']['start_time'])) {
                $_SESSION['user']['start_time'] = time();
            }     

            // Tiempo de vida (1 hora)
            $session_lifetime = 3600;

            // Si ha pasado más de 1 hora, cerramos sesión
            if (time() - $_SESSION['user']['start_time'] > $session_lifetime) {
                session_unset();     // elimina variables de sesión
                session_destroy();   // destruye la sesión
                header("Location: index.php&controller=usuario?action=login");
                exit();
            } 
        }
    ?>
    <header>
        <nav class="container">
            <a href="index.php" id="alogo"><div class="logo">ShopCat</div></a>
            <ul class="nav-links">
                <li><a href="index.php">Inicio</a></li>
                <li><a href="index.php?controller=producto&action=verTodos">Productos</a></li>
                <li class="dropdown">
                    <a href="#" class="dropbtn" id="btnCategorias">Categorías</a>
                    <ul class="dropdown-content" id="menuCategorias">
                        <?php
                            $categoria = new Categoria();
                            $cat = $categoria->getCategorias(); //Obtener categorías desde el modelo

                            if ($cat && $cat->num_rows > 0) {
                                while ($fila = $cat->fetch_assoc()) {   // Iterar sobre las categorías
                                    $nombre = htmlspecialchars($fila['nombre']);
                                    $id = $fila['id'];
                                    echo "<li><a href='index.php?controller=categoria&action=listarProd&id=" . $id . "&nombre=" . urlencode($nombre) . "'>" . htmlspecialchars($nombre) . "</a></li>";
                                }
                            } else {
                                echo "<li><a href='#'>No hay categorías</a></li>";
                            }
                        ?>
                    </ul>
                    </li>

                <li><a href="#contacto">Contacto</a></li>
            </ul>
            
                <?php
                    if(isset($_SESSION['user'])) {
                        echo '<a class="login-registro" href="index.php?controller=usuario&action=perfil">';
                        echo'<button class="session-user">'.$_SESSION['user']['nombre'].'</button>';
                        echo '</a>';
                    } else {
                        echo '<a class="login-registro" href="index.php?controller=usuario&action=login">';
                        echo '<button class="login-registro-btn">Login/Registro</button>';
                        echo '</a>';
                    }
                ?>
            
            <div class="cart-icon">
                <a href="index.php?controller=carrito&action=index" class="carrito">🛒 Carrito <span class="cart-count" id="cartCount">0</span></a>
            </div>
        </nav>
    </header>