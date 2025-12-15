<?php
session_start();
if(($_SESSION['rol'] ?? '') != 'caja'){
  header("Location: ../index.php");
  exit;
}

include "../config/conexion.php";
$cn = conectar();

$fecha = $_GET['fecha'] ?? date('Y-m-d');

$q = mysqli_query($cn,
"SELECT * FROM cierres_caja WHERE fecha = '$fecha' LIMIT 1");

$c = mysqli_fetch_assoc($q);
if(!$c){ die("No hay cierre para esta fecha"); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Cierre de Caja</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @media print { button{display:none} }
  </style>
</head>
<body class="bg-white p-6">
  <div class="max-w-sm mx-auto">
    <h1 class="text-2xl font-black text-center mb-4">📊 Cierre de Caja</h1>
    <p class="text-center text-sm mb-4"><?= $fecha ?></p>

    <div class="space-y-2 text-sm">
      <div class="flex justify-between"><span>Pedidos</span><b><?= $c['pedidos'] ?></b></div>
      <div class="flex justify-between"><span>Total</span><b>$<?= number_format($c['total'],0) ?></b></div>
      <div class="flex justify-between"><span>Efectivo</span><b>$<?= number_format($c['efectivo'],0) ?></b></div>
      <div class="flex justify-between"><span>Nequi</span><b>$<?= number_format($c['nequi'],0) ?></b></div>
      <div class="flex justify-between"><span>Tarjeta</span><b>$<?= number_format($c['tarjeta'],0) ?></b></div>
    </div>

    <button onclick="window.print()"
      class="mt-6 w-full rounded-xl bg-emerald-500 text-white py-3 font-semibold">
      🖨️ Imprimir
    </button>
  </div>
</body>
</html>
