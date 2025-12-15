<?php
session_start();
if(($_SESSION['rol'] ?? '') != 'caja'){
  header("Location: ../index.php");
  exit;
}

include "../config/conexion.php";
$cn = conectar();

// Fecha de hoy
$hoy = date('Y-m-d');

/* ===========================
   VALIDAR SI YA EXISTE CIERRE
=========================== */
$yaCerradoQ = mysqli_query(
  $cn,
  "SELECT id FROM cierres_caja WHERE fecha = '$hoy' LIMIT 1"
);
$existeCierre = mysqli_num_rows($yaCerradoQ) > 0;

/* ===========================
   RESUMEN DEL DÍA (FACTURAS)
=========================== */
$res = mysqli_query($cn,
"SELECT
  COUNT(*) pedidos,
  SUM(total) total,
  SUM(CASE WHEN metodo_pago='efectivo' THEN total ELSE 0 END) efectivo,
  SUM(CASE WHEN metodo_pago='nequi' THEN total ELSE 0 END) nequi,
  SUM(CASE WHEN metodo_pago='tarjeta' THEN total ELSE 0 END) tarjeta
 FROM facturas
 WHERE DATE(fecha) = '$hoy'");

$data = mysqli_fetch_assoc($res);

// Valores seguros
$pedidos  = (int)($data['pedidos'] ?? 0);
$total    = (float)($data['total'] ?? 0);
$efectivo = (float)($data['efectivo'] ?? 0);
$nequi    = (float)($data['nequi'] ?? 0);
$tarjeta  = (float)($data['tarjeta'] ?? 0);

/* ===========================
   GUARDAR CIERRE (UNA SOLA VEZ)
=========================== */
$msg = "";
if(isset($_POST['cerrar']) && !$existeCierre){
  mysqli_query($cn,
  "INSERT INTO cierres_caja (fecha, total, efectivo, nequi, tarjeta, pedidos)
   VALUES ('$hoy', $total, $efectivo, $nequi, $tarjeta, $pedidos)");

  $msg = "Caja cerrada correctamente ✅";
  $existeCierre = true;
}

$title = "Cierre de Caja | RestoFast";
include "../partials/layout_top.php";
?>

<h1 class="text-2xl font-semibold mb-4">📊 Cierre de Caja — <?= $hoy ?></h1>

<?php if($msg){ ?>
  <div class="mb-4 rounded-2xl bg-emerald-500/10 border border-emerald-400/20 p-4 text-emerald-200">
    <?= $msg ?>
  </div>
<?php } ?>

<div class="grid md:grid-cols-2 gap-4">
  <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
    <div class="text-slate-300">Pedidos del día</div>
    <div class="text-3xl font-black"><?= $pedidos ?></div>
  </div>

  <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
    <div class="text-slate-300">Total del día</div>
    <div class="text-3xl font-black">$<?= number_format($total,0) ?></div>
  </div>

  <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
    <div class="text-slate-300">Efectivo</div>
    <div class="text-xl font-bold">$<?= number_format($efectivo,0) ?></div>
  </div>

  <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
    <div class="text-slate-300">Nequi</div>
    <div class="text-xl font-bold">$<?= number_format($nequi,0) ?></div>
  </div>

  <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
    <div class="text-slate-300">Tarjeta</div>
    <div class="text-xl font-bold">$<?= number_format($tarjeta,0) ?></div>
  </div>
</div>

<!-- BLOQUE DE ACCIÓN -->
<?php if($existeCierre){ ?>
  <div class="mt-6 rounded-2xl bg-yellow-500/10 border border-yellow-400/20 p-4 text-yellow-200">
    🔒 La caja de hoy <b>ya fue cerrada</b>.
    <a href="cierre_print.php?fecha=<?= $hoy ?>"
       class="underline ml-2">Imprimir cierre</a>
  </div>
<?php } else { ?>
  <form method="POST" class="mt-6">
    <button name="cerrar"
      class="rounded-2xl bg-gradient-to-r from-emerald-400 to-cyan-400
             px-6 py-3 font-semibold text-slate-950 hover:opacity-90">
      Cerrar caja 🔒
    </button>
  </form>
<?php } ?>

<?php include "../partials/layout_bottom.php"; ?>
