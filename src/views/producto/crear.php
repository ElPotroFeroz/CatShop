<div id="form-container">
    <h3>Crear nuevo producto</h3>
    <form action="index.php?controller=producto&action=add" method="POST" enctype="multipart/form-data">
        <label>Nombre:</label>
        <input type="text" name="nombre" required>

        <label>Descripción:</label>
        <textarea name="descripcion"></textarea>

        <label>Precio:</label>
        <input type="number" name="precio" step="0.01" required>

        <label>Stock:</label>
        <input type="number" name="stock" required>

        <label for="categoria_id">Categoría:</label>
        <select name="categoria_id" id="categoria_id" required>
            <option value="">-- Selecciona una categoría --</option>
            <option value="1">Pelos</option>
            <option value="2">Juguetes</option>
        </select>

        <label>Imagen del producto:</label>
        <input type="file" name="imagen" accept="image/*">

        <input type="submit" value="Guardar producto">
    </form>
</div>