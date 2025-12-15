<?php
include "../config/conexion.php";
$cn = conectar();

$mesa_id = $_GET['mesa'] ?? 0;

// marcar mesa ocupada
mysqli_query($cn,"UPDATE mesas SET estado='ocupada' WHERE id=$mesa_id");

$productos = mysqli_query($cn,
"SELECT id, nombre, precio 
 FROM productos 
 WHERE estado=1 AND stock>0");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Menú | RestoFast</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 p-4">

<h1 class="text-2xl font-bold mb-4 text-center">🍽️ Menú</h1>

<form action="enviar_pedido.php" method="POST" class="space-y-4">
<input type="hidden" name="mesa_id" value="<?= $mesa_id ?>">

<?php while($p = mysqli_fetch_assoc($productos)){ ?>
  <div class="flex items-center justify-between bg-white/5 p-4 rounded-xl">
    <div>
      <div class="font-semibold"><?= htmlspecialchars($p['nombre']) ?></div>
      <div class="text-sm text-slate-300">$<?= number_format($p['precio'],0) ?></div>
    </div>
    <input type="number" name="cantidades[<?= $p['id'] ?>]" min="0" value="0"
      class="w-16 text-center bg-slate-900 rounded-lg">
  </div>
<?php } ?>

<button class="w-full bg-emerald-500 py-3 rounded-xl font-semibold text-black">
  Enviar pedido 🚀
</button>
</form>

</body>
</html>
