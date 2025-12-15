<?php
session_start();
include "../config/conexion.php";
$cn = conectar();

mysqli_query($cn, "INSERT INTO pedidos () VALUES ()");
$pedido_id = mysqli_insert_id($cn);

foreach($_POST['cantidades'] as $producto_id => $cantidad){
    if($cantidad > 0){
        mysqli_query($cn,
        "INSERT INTO detalle_pedido (pedido_id, producto_id, cantidad)
         VALUES ($pedido_id, $producto_id, $cantidad)");
    }
}

header("Location: dashboard.php");
