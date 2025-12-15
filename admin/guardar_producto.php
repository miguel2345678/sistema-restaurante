<?php
include "../config/conexion.php";
$cn = conectar();

mysqli_query($cn,
"INSERT INTO productos (nombre, precio, categoria_id, stock, stock_minimo)
 VALUES (
 '{$_POST['nombre']}',
 '{$_POST['precio']}',
 '{$_POST['categoria_id']}',
 '{$_POST['stock']}',
 '{$_POST['stock_minimo']}'
 )");

header("Location: productos.php");
