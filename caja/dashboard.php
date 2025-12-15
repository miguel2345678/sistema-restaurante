<?php
session_start();
if(($_SESSION['rol'] ?? '') != 'caja'){
  header("Location: ../index.php");
  exit;
}

include "../config/conexion.php";
$cn = conectar();

$title = "Caja | RestoFast";
include "../partials/layout_top.php";

// SOLO pedidos LISTOS
$pedidos = mysqli_query(
  $cn,
  "SELECT * FROM pedidos WHERE estado = 'listo' ORDER BY id DESC"
);
?>

<div class="flex items-start justify-between gap-4 flex-wrap">
  <div>
    <h1 class="text-2xl font-semibold">💰 Caja</h1>
    <p class="text-slate-300 text-sm">
      Pedidos listos para cobrar. Total automático + método de pago.
    </p>
  </div>

  <div class="flex gap-2">
    <!-- ACTUALIZAR MANUAL -->
    <button onclick="location.reload()"
      class="rounded-2xl bg-white/10 border border-white/20
             px-4 py-2 text-sm hover:bg-white/20">
      🔄 Actualizar pedidos
    </button>

    <!-- CIERRE DE CAJA -->
    <a href="cierre.php"
       class="rounded-2xl bg-white/10 border border-white/20
              px-4 py-2 text-sm hover:bg-white/20">
      📊 Cierre de caja
    </a>
  </div>
</div>

<div class="mt-6 grid gap-4">

  <?php if(mysqli_num_rows($pedidos) == 0){ ?>
    <div class="rounded-3xl border border-white/10 bg-white/5 p-6 text-slate-300">
      ✅ No hay pedidos pendientes de cobro
    </div>
  <?php } ?>

  <?php while($p = mysqli_fetch_assoc($pedidos)){ ?>

    <?php
      // Detalle del pedido
      $det = mysqli_query(
        $cn,
        "SELECT d.cantidad, pr.nombre, pr.precio
         FROM detalle_pedido d
         JOIN productos pr ON d.producto_id = pr.id
         WHERE d.pedido_id = ".$p['id']
      );

      $total = 0;
      $items = [];

      while($d = mysqli_fetch_assoc($det)){
        $subtotal = $d['cantidad'] * $d['precio'];
        $total += $subtotal;
        $items[] = $d;
      }
    ?>

    <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
      <div class="flex items-center justify-between">
        <div class="text-lg font-semibold">
          Pedido #<?= $p['id'] ?>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-semibold
          bg-emerald-400/10 text-emerald-200 border border-emerald-400/20">
          LISTO
        </span>
      </div>

      <div class="mt-4 space-y-2">
        <?php foreach($items as $it){ ?>
          <?php $subtotal = $it['cantidad'] * $it['precio']; ?>
          <div class="flex items-center justify-between text-sm
                      border-b border-white/10 pb-2">
            <div class="text-slate-200">
              <b><?= $it['cantidad'] ?>x</b>
              <?= htmlspecialchars($it['nombre']) ?>
            </div>
            <div class="text-slate-300">
              $<?= number_format($subtotal, 0) ?>
            </div>
          </div>
        <?php } ?>
      </div>

      <div class="mt-4 flex items-center justify-between">
        <div class="text-slate-300">Total</div>
        <div class="text-xl font-black">
          $<?= number_format($total, 0) ?>
        </div>
      </div>

      <!-- FORM FACTURAR -->
      <form action="facturar.php" method="POST"
            class="mt-4 flex flex-wrap items-center gap-3"
            onsubmit="return validarPago(this)">

        <input type="hidden" name="pedido_id" value="<?= $p['id'] ?>">
        <input type="hidden" name="total" value="<?= $total ?>">

        <select name="metodo_pago" required
          class="rounded-2xl border border-white/10 bg-slate-900/60
                 px-4 py-3 text-sm outline-none
                 focus:ring-2 focus:ring-cyan-400">
          <option value="">Método de pago</option>
          <option value="efectivo">Efectivo</option>
          <option value="nequi">Nequi</option>
          <option value="tarjeta">Tarjeta</option>
        </select>

        <!-- PAGA CON -->
        <input type="number" name="paga_con"
               placeholder="Paga con"
               min="<?= $total ?>"
               required
               class="rounded-2xl border border-white/10 bg-slate-900/60
                      px-4 py-3 text-sm w-32 outline-none
                      focus:ring-2 focus:ring-emerald-400"
               oninput="calcularCambio(this, <?= $total ?>)">

        <!-- MOSTRAR CAMBIO -->
        <div class="text-sm text-slate-300">
          Cambio:
          <span class="font-semibold" id="cambio_<?= $p['id'] ?>">$0</span>
        </div>

        <button
          class="rounded-2xl bg-gradient-to-r from-emerald-400 to-cyan-400
                 px-5 py-3 text-sm font-semibold text-slate-950
                 hover:opacity-90">
          Facturar ✅
        </button>
      </form>
    </div>

  <?php } ?>
</div>

<!-- SCRIPTS -->
<script>
  // Evita volver atrás con caché
  window.onpageshow = function(event) {
    if (event.persisted) window.location.reload();
  };

  // Calcula cambio en tiempo real
  function calcularCambio(input, total){
    const paga = Number(input.value || 0);
    const cambio = paga - total;
    const span = input.closest('form')
                      .querySelector('[id^="cambio_"]');
    if(span){
      span.innerText = cambio >= 0
        ? `$${cambio.toLocaleString('es-CO')}`
        : '$0';
    }
  }

  // Valida que el pago alcance
  function validarPago(form){
    const total = Number(form.total.value);
    const paga  = Number(form.paga_con.value);
    if(paga < total){
      alert('El valor pagado no puede ser menor al total.');
      return false;
    }
    return true;
  }
</script>

<?php include "../partials/layout_bottom.php"; ?>
