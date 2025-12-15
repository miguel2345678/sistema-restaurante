<?php
session_start();
if($_SESSION['rol'] != 'admin'){
    header("Location: ../index.php");
}
include "../config/conexion.php";
$cn = conectar();
?>

<h2>👥 Gestión de Usuarios</h2>

<form action="guardar_usuario.php" method="POST">
    <input type="text" name="nombre" placeholder="Nombre completo" required>
    <input type="text" name="usuario" placeholder="Usuario" required>
    <input type="password" name="password" placeholder="Contraseña" required>

    <select name="rol" required>
        <option value="">Rol</option>
        <option value="admin">Admin</option>
        <option value="mesero">Mesero</option>
        <option value="cocina">Cocina</option>
        <option value="caja">Caja</option>
    </select>

    <button>Crear usuario</button>
</form>

<hr>

<h3>Usuarios existentes</h3>

<?php
$usuarios = mysqli_query($cn, "SELECT * FROM usuarios");
while($u = mysqli_fetch_assoc($usuarios)){
?>
<div>
    <?= $u['nombre'] ?> (<?= $u['rol'] ?>)
    <?= $u['estado'] ? '🟢' : '🔴' ?>
</div>
<?php } ?>
