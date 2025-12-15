<?php
session_start();
if($_SESSION['rol'] != 'mesero'){
    header("Location: ../index.php");
}
include "../config/conexion.php";
$cn = conectar();

$productos = mysqli_query($cn,
"SELECT p.id, p.nombre, p.precio, c.nombre AS categoria, p.stock
 FROM productos p
 JOIN categorias c ON p.categoria_id = c.id
 WHERE p.estado=1 AND p.stock > 0");

?>

<h2>🍔 Menú</h2>

<form action="crear_pedido.php" method="POST">
<table border="1" cellpadding="8">
<tr>
    <th>Producto</th>
    <th>Precio</th>
    <th>Cantidad</th>
</tr>

<?php while($p = mysqli_fetch_assoc($productos)){ ?>
<tr>
    <td><?= $p['nombre'] ?></td>
    <td>$<?= $p['precio'] ?></td>
    <td>
        <input type="number" name="cantidades[<?= $p['id'] ?>]" min="0" value="0">
    </td>
</tr>
<?php } ?>

</table>

<br>
<button>Enviar pedido a cocina</button>
</form>

<a href="../logout.php">Cerrar sesión</a>
