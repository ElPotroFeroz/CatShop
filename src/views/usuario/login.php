<div class="login-container">
    <h1>Iniciar Sesión</h1>
    <?php
        if(isset($_SESSION['register']) && $_SESSION['register'] == "complete"){
            echo "<strong class='alert_green'>Registro completado! Ya puedes loggearte</strong>";
        } elseif(isset($_SESSION['register']) && $_SESSION['register'] == "failed"){
            echo "<strong class='alert_red'>Registro fallido, introduce bien los datos</strong>";
        }
    ?>
    <form action="index.php?controller=usuario&action=iniciarSesion" method="POST">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>
        
        <label for="password">Contraseña:</label>
        <input type="password" id="password" name="password" required>
        
        <input type="submit" value="Iniciar Sesión">
    </form>
    
    <div class="login-register-link">
        ¿No tienes cuenta? 
        <a href="index.php?controller=usuario&action=registro">Regístrate aquí</a>
    </div>
</div>