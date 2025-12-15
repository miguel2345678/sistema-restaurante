<?php
include "../config/conexion.php";
$cn = conectar();

$mesa = $_POST['mesa_id'];

mysqli_query($cn,
"INSERT INTO pedidos (mesa_id) VALUES ($mesa)");

$pedido_id = mysqli_insert_id($cn);

foreach($_POST['cantidades'] as $prod => $cant){
    if($cant > 0){
        mysqli_query($cn,
        "INSERT INTO detalle_pedido (pedido_id, producto_id, cantidad)
         VALUES ($pedido_id, $prod, $cant)");
    }
}

header("Location: gracias.php");
