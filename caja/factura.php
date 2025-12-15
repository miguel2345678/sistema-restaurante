<?php
include "../config/conexion.php";
$cn = conectar();

$pedido_id = $_GET['pedido'] ?? 0;

/* ===========================
   OBTENER DATOS DE FACTURA
=========================== */
$factura_q = mysqli_query($cn,
"SELECT f.id, f.total, f.metodo_pago, f.fecha
 FROM facturas f
 WHERE f.pedido_id = $pedido_id");

$f = mysqli_fetch_assoc($factura_q);

/* ===========================
   DETALLE DEL PEDIDO
=========================== */
$detalle = mysqli_query($cn,
"SELECT d.cantidad, p.nombre, p.precio
 FROM detalle_pedido d
 JOIN productos p ON d.producto_id = p.id
 WHERE d.pedido_id = $pedido_id");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Factura | RestoFast</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    @media print {
      button { display: none; }
      body { background: white !important; }
    }
  </style>
</head>

<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">

<div class="w-full max-w-sm bg-white rounded-2xl shadow-lg p-6">

  <!-- ENCABEZADO -->
  <div class="text-center mb-4">
    <div class="text-3xl font-black">🍽️ RestoFast</div>
    <div class="text-xs text-gray-500">Sistema de Restaurante</div>
  </div>

  <!-- INFO FACTURA -->
  <div class="text-sm mb-4 space-y-1">
    <div class="flex justify-between">
      <span class="font-semibold">Factura #</span>
      <span><?= $f['id'] ?? '-' ?></span>
    </div>
    <div class="flex justify-between">
      <span class="font-semibold">Pedido #</span>
      <span><?= $pedido_id ?></span>
    </div>
    <div class="flex justify-between">
      <span class="font-semibold">Fecha</span>
      <span><?= $f['fecha'] ?? '-' ?></span>
    </div>
    <div class="flex justify-between">
      <span class="font-semibold">Pago</span>
      <span><?= ucfirst($f['metodo_pago'] ?? '-') ?></span>
    </div>
  </div>

  <hr class="my-3">

  <!-- DETALLE -->
  <div class="text-sm space-y-2">
    <?php
    $total = 0;
    while($d = mysqli_fetch_assoc($detalle)){
      $subtotal = $d['cantidad'] * $d['precio'];
      $total += $subtotal;
    ?>
      <div class="flex justify-between">
        <span><?= $d['cantidad'] ?>x <?= htmlspecialchars($d['nombre']) ?></span>
        <span>$<?= number_format($subtotal,0) ?></span>
      </div>
    <?php } ?>
  </div>

  <hr class="my-3">

  <!-- TOTAL -->
  <div class="flex justify-between items-center text-lg font-black">
    <span>TOTAL</span>
    <span>$<?= number_format($total,0) ?></span>
  </div>

  <!-- FOOTER -->
  <div class="mt-4 text-center text-xs text-gray-500">
    Gracias por su compra ❤️<br>
    Vuelva pronto
  </div>

  <!-- BOTÓN IMPRIMIR -->
  <button onclick="window.print()"
    class="mt-5 w-full rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white py-3 font-semibold">
    🖨️ Imprimir factura
  </button>

</div>

</body>
</html>
