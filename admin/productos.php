<?php
session_start();
if($_SESSION['rol'] != 'admin'){
    header("Location: ../index.php");
}
include "../config/conexion.php";
$cn = conectar();
?>

<h2>📦 Productos e Inventario</h2>

<form action="guardar_producto.php" method="POST">
    <input name="nombre" placeholder="Producto" required>
    <input name="precio" type="number" step="0.01" placeholder="Precio" required>
    <input name="stock" type="number" placeholder="Stock" required>
    <input name="stock_minimo" type="number" placeholder="Stock mínimo" required>

    <select name="categoria_id">
        <?php
        $cats = mysqli_query($cn,"SELECT * FROM categorias");
        while($c = mysqli_fetch_assoc($cats)){
            echo "<option value='{$c['id']}'>{$c['nombre']}</option>";
        }
        ?>
    </select>

    <button>Guardar</button>
</form>
