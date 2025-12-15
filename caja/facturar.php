<?php
include "../config/conexion.php";
$cn = conectar();

// Validación básica
if (
    !isset($_POST['pedido_id']) ||
    !isset($_POST['total']) ||
    !isset($_POST['metodo_pago'])
) {
    header("Location: dashboard.php");
    exit;
}

$pedido = intval($_POST['pedido_id']);
$total = floatval($_POST['total']);
$metodo = $_POST['metodo_pago'];

/* ===========================
   1. CREAR FACTURA
=========================== */
mysqli_query($cn,
"INSERT INTO facturas (pedido_id, total, metodo_pago)
 VALUES ($pedido, $total, '$metodo')");

/* ===========================
   2. DESCONTAR INVENTARIO
=========================== */
$detalles = mysqli_query($cn,
"SELECT producto_id, cantidad
 FROM detalle_pedido
 WHERE pedido_id = $pedido");

while ($d = mysqli_fetch_assoc($detalles)) {
    mysqli_query(
        $cn,
        "UPDATE productos
         SET stock = stock - {$d['cantidad']}
         WHERE id = {$d['producto_id']}"
    );
}

/* ===========================
   3. MARCAR PEDIDO COMO ENTREGADO
=========================== */
mysqli_query(
    $cn,
    "UPDATE pedidos
     SET estado = 'entregado'
     WHERE id = $pedido"
);

/* ===========================
   4. IR A LA FACTURA
=========================== */
header("Location: factura.php?pedido=$pedido");
exit;
