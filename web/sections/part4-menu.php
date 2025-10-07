<?php
$plato = "Pizza artesanal de masa madre con burrata y pesto casero";
$precio = 14.75;
$precioFormateado = number_format($precio, 2, ',', '.');
$descripcion = "Un plato sencillo pero especial: mezcla tradición italiana con creatividad.";
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Menú Favorito — Anas Kharbouch</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <header class="site-header">
    <h1>Menú Favorito</h1>
  </header>

  <main class="container">
    <article class="card">
      <h3><?= ($plato) ?></h3>
      <p class="price">€ <?= $precioFormateado ?></p>
      <p><?= ($descripcion) ?></p>
    </article>
    <p style="margin-top:1rem;"><a href="index.php">⬅ Volver al menú</a></p>
  </main>
</body>
</html>
