<?php
$destino = "Kioto, Japón";
$dias = 12;
$plan = "Explorar templos, perderme en callejones con faroles de papel y probar ramen en cada esquina.";
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Próximo Viaje — Anas Kharbouch</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <header class="site-header">
    <h1>Próximo Viaje</h1>
  </header>

  <main class="container">
    <article class="card">
      <p>Destino: <strong><?= ($destino) ?></strong></p>
      <p>Duración: <?= $dias ?> días</p>
      <p><?= ($plan) ?></p>
    </article>
    <p style="margin-top:1rem;"><a href="index.php">⬅ Volver al menú</a></p>
  </main>
</body>
</html>
