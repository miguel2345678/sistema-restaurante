<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>RestoFast | Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 grid place-items-center px-4">

  <div class="w-full max-w-md">
    <div class="mb-6 flex items-center gap-3 justify-center">
      <div class="h-14 w-14 rounded-2xl bg-gradient-to-br from-emerald-400 to-cyan-400 grid place-items-center text-slate-950 font-black text-xl">RF</div>
      <div>
        <div class="text-xl font-semibold leading-tight text-center">RestoFast</div>
        <div class="text-sm text-slate-300 text-center">Ingresa con tu rol</div>
      </div>
    </div>

    <form action="validar_login.php" method="POST"
      class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-lg backdrop-blur">
      <label class="text-sm text-slate-300">Usuario</label>
      <input name="usuario" required
        class="mt-1 w-full rounded-2xl border border-white/10 bg-slate-900/60 px-4 py-3 outline-none focus:ring-2 focus:ring-emerald-400"
        placeholder="Ej: mesero1">

      <label class="mt-4 block text-sm text-slate-300">Contraseña</label>
      <input type="password" name="password" required
        class="mt-1 w-full rounded-2xl border border-white/10 bg-slate-900/60 px-4 py-3 outline-none focus:ring-2 focus:ring-cyan-400"
        placeholder="********">

      <button class="mt-6 w-full rounded-2xl bg-gradient-to-r from-emerald-400 to-cyan-400 py-3 font-semibold text-slate-950 hover:opacity-90">
        Entrar 🚀
      </button>

      <p class="mt-4 text-xs text-slate-400 text-center">
        Tip: Admin por defecto: <span class="text-slate-200 font-semibold">admin / admin123</span>
      </p>
    </form>
  </div>

</body>
</html>
