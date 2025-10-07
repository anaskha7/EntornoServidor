<?php
$entradas = [
  ["Conferencia principal", 95.00],
  ["Taller de creatividad web", 60.00],
  ["Networking + cena", 35.00]
];
$total = array_sum(array_column($entradas, 1));
$fmt = fn($n) => number_format($n, 2, ',', '.');
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Evento — Anas Kharbouch</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <header class="site-header">
    <h1>Coste de un Evento</h1>
  </header>

  <main class="container">
    <div class="card">
      <?php foreach ($entradas as $item): ?>
        <div class="row"><span><?= ($item[0]) ?></span><span>€ <?= $fmt($item[1]) ?></span></div>
      <?php endforeach; ?>
      <hr>
      <div class="row total"><span>Total</span><span>€ <?= $fmt($total) ?></span></div>
    </div>
    <p style="margin-top:1rem;"><a href="index.php">⬅ Volver al menú</a></p>
  </main>
</body>
</html>
