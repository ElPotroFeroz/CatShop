<div class="registro-container">
    <h1>Registro de Usuario</h1>
    <form action="index.php?controller=usuario&action=saveUsuario" method="POST">
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ ]+" required>
        
        <label for="apellidos">Apellidos:</label>
        <input type="text" id="apellidos" name="apellidos" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ ]+" required>

        <label for="direccion">Dirección:</label>
        <input type="text" id="direccion" name="direccion" required>

        <label for="telefono">Telefono:</label>
        <input type="text" id="telefono" name="telefono" pattern="[0-9]{9,}" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>
        
        <label for="password">Contraseña:</label>
        <input type="password" id="password" name="password" minlength="3" required>
        
        <input type="submit" value="Registrar">
    </form>
</div>