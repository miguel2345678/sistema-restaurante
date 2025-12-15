<?php
session_start();
if(($_SESSION['rol'] ?? '') != 'cocina'){
  header("Location: ../index.php"); exit;
}
include "../config/conexion.php";
$cn = conectar();

$title = "Cocina | RestoFast";
include "../partials/layout_top.php";

$pedidos = mysqli_query($cn,"SELECT * FROM pedidos WHERE estado='pendiente' ORDER BY id ASC");
?>

<div class="flex items-start justify-between gap-4 flex-wrap">
  <div>
    <h1 class="text-2xl font-semibold">👨‍🍳 Cocina</h1>
    <p class="text-slate-300 text-sm">Pedidos en cola. Marca como listo cuando termines.</p>
  </div>
  <div class="text-xs text-slate-400">
    Auto-refresh: <span class="font-semibold text-slate-200">cada 10s</span>
  </div>
</div>

<div class="mt-6 grid gap-4">
  <?php if(mysqli_num_rows($pedidos) == 0){ ?>
    <div class="rounded-3xl border border-white/10 bg-white/5 p-6 text-slate-300">
      No hay pedidos pendientes ✅
    </div>
  <?php } ?>

  <?php while($p = mysqli_fetch_assoc($pedidos)){ ?>
    <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
      <div class="flex items-center justify-between">
        <div class="text-lg font-semibold">Pedido #<?= $p['id'] ?></div>
        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-400/10 text-amber-200 border border-amber-400/20">
          PENDIENTE
        </span>
      </div>

      <div class="mt-4 space-y-2">
        <?php
          $det = mysqli_query($cn,
          "SELECT d.cantidad, pr.nombre
           FROM detalle_pedido d
           JOIN productos pr ON d.producto_id = pr.id
           WHERE d.pedido_id=".$p['id']);

          while($d = mysqli_fetch_assoc($det)){
        ?>
          <div class="flex items-center justify-between text-sm border-b border-white/10 pb-2">
            <div><b><?= $d['cantidad'] ?>x</b> <?= htmlspecialchars($d['nombre']) ?></div>
            <div class="text-slate-400">en preparación</div>
          </div>
        <?php } ?>
      </div>

      <div class="mt-4">
        <a href="marcar_listo.php?id=<?= $p['id'] ?>"
          class="inline-flex items-center gap-2 rounded-2xl bg-emerald-500/90 hover:bg-emerald-500 px-5 py-3 text-sm font-semibold text-white">
          ✅ Marcar listo
        </a>
      </div>
    </div>
  <?php } ?>
</div>

<script>
  setTimeout(() => location.reload(), 10000);
</script>

<?php include "../partials/layout_bottom.php"; ?>
