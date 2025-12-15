<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$rol = $_SESSION['rol'] ?? null;
$usuario_id = $_SESSION['id'] ?? null;

function e($str){ return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title ?? 'RestoFast') ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-slate-950 text-slate-100">
  <script>
    // Modo oscuro/claro (por si luego quieres modo claro)
    (function(){
      const mode = localStorage.getItem('rf_mode') || 'dark';
      if(mode === 'light'){
        document.body.classList.remove('bg-slate-950','text-slate-100');
        document.body.classList.add('bg-slate-50','text-slate-900');
      }
    })();
  </script>

  <header class="sticky top-0 z-50 border-b border-white/10 bg-slate-950/80 backdrop-blur">
    <div class="mx-auto max-w-6xl px-4 py-3 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <div class="h-10 w-10 rounded-2xl bg-gradient-to-br from-emerald-400 to-cyan-400 grid place-items-center text-slate-950 font-black">RF</div>
        <div>
          <div class="font-semibold leading-tight">RestoFast</div>
          <div class="text-xs text-slate-300">Sistema de Restaurante</div>
        </div>
      </div>

      <div class="flex items-center gap-2">
        <button id="modeBtn"
          class="px-3 py-2 rounded-xl border border-white/10 bg-white/5 hover:bg-white/10 text-sm">
          🌙/☀️
        </button>

        <a href="../logout.php"
           class="px-3 py-2 rounded-xl bg-rose-500/90 hover:bg-rose-500 text-sm font-semibold">
          Cerrar sesión
        </a>
      </div>
    </div>

    <nav class="mx-auto max-w-6xl px-4 pb-3">
      <div class="flex flex-wrap gap-2 text-sm">
        <?php if($rol === 'admin'){ ?>
          <a class="px-3 py-2 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10" href="dashboard.php">🏠 Admin</a>
          <a class="px-3 py-2 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10" href="usuarios.php">👥 Usuarios</a>
          <a class="px-3 py-2 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10" href="productos.php">📦 Productos</a>
        <?php } ?>

        <?php if($rol === 'mesero'){ ?>
          <a class="px-3 py-2 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10" href="dashboard.php">🍔 Menú / Pedidos</a>
        <?php } ?>

        <?php if($rol === 'cocina'){ ?>
          <a class="px-3 py-2 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10" href="dashboard.php">👨‍🍳 Cocina</a>
        <?php } ?>

        <?php if($rol === 'caja'){ ?>
          <a class="px-3 py-2 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10" href="dashboard.php">💰 Caja</a>
        <?php } ?>

        <span class="ml-auto text-xs text-slate-300 px-3 py-2">
          Rol: <span class="font-semibold text-slate-100"><?= e($rol) ?></span>
        </span>
      </div>
    </nav>
  </header>

  <main class="mx-auto max-w-6xl px-4 py-6">
    <script>
      document.getElementById('modeBtn')?.addEventListener('click', () => {
        const isDark = document.body.classList.contains('bg-slate-950');
        if(isDark){
          document.body.classList.remove('bg-slate-950','text-slate-100');
          document.body.classList.add('bg-slate-50','text-slate-900');
          localStorage.setItem('rf_mode','light');
        }else{
          document.body.classList.remove('bg-slate-50','text-slate-900');
          document.body.classList.add('bg-slate-950','text-slate-100');
          localStorage.setItem('rf_mode','dark');
        }
      });
    </script>
