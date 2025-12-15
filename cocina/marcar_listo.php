<?php
include "../config/conexion.php";
$cn = conectar();

$id = $_GET['id'];
mysqli_query($cn,
"UPDATE pedidos SET estado='listo' WHERE id=$id");

header("Location: dashboard.php");
