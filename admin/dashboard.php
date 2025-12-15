<?php
session_start();
if(($_SESSION['rol'] ?? '') != 'admin'){
  header("Location: ../index.php"); exit;
}
include "../config/conexion.php";
$cn = conectar();

$title = "Admin | RestoFast";
include "../partials/layout_top.php";

$alertas = mysqli_query($cn,
"SELECT nombre, stock, stock_minimo 
 FROM productos 
 WHERE stock <= stock_minimo");
?>

<div class="grid gap-4 md:grid-cols-3">
  <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
    <div class="text-sm text-slate-300">Módulo</div>
    <div class="text-xl font-semibold mt-1">Panel Admin 👨‍💼</div>
    <div class="text-sm text-slate-400 mt-2">Gestiona usuarios, productos e inventario.</div>
  </div>

  <a href="usuarios.php" class="rounded-3xl border border-white/10 bg-white/5 p-5 hover:bg-white/10 transition">
    <div class="text-sm text-slate-300">Acceso rápido</div>
    <div class="text-lg font-semibold mt-1">👥 Usuarios</div>
    <div class="text-sm text-slate-400 mt-2">Crear / activar / desactivar cuentas.</div>
  </a>

  <a href="productos.php" class="rounded-3xl border border-white/10 bg-white/5 p-5 hover:bg-white/10 transition">
    <div class="text-sm text-slate-300">Acceso rápido</div>
    <div class="text-lg font-semibold mt-1">📦 Productos</div>
    <div class="text-sm text-slate-400 mt-2">Menú + stock + stock mínimo.</div>
  </a>
</div>

<div class="mt-6 rounded-3xl border border-white/10 bg-white/5 p-5">
  <div class="flex items-center justify-between gap-2">
    <h2 class="text-lg font-semibold">⚠️ Alertas de Inventario</h2>
    <span class="text-xs text-slate-400">Se muestra cuando stock ≤ stock mínimo</span>
  </div>

  <div class="mt-4 space-y-3">
    <?php if(mysqli_num_rows($alertas) == 0){ ?>
      <div class="rounded-2xl border border-emerald-400/20 bg-emerald-400/10 p-4 text-emerald-200">
        ✅ Todo el inventario está en buen estado
      </div>
    <?php } ?>

    <?php while($a = mysqli_fetch_assoc($alertas)){ ?>
      <div class="rounded-2xl border border-rose-500/20 bg-rose-500/10 p-4">
        <div class="font-semibold">🚨 <?= htmlspecialchars($a['nombre']) ?></div>
        <div class="text-sm text-slate-200/90">
          Stock: <b><?= $a['stock'] ?></b> — Mínimo: <b><?= $a['stock_minimo'] ?></b>
        </div>
      </div>
    <?php } ?>
  </div>
</div>

<?php include "../partials/layout_bottom.php"; ?>
