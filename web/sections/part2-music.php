<?php
$cancion = "Bohemian Rhapsody";
$artista = "Queen";
$motivo = "Es una mezcla única de estilos que demuestra cómo la música puede romper todas las reglas.";
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Música Favorita — Anas Kharbouch</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <header class="site-header">
    <h1>Música Favorita</h1>
  </header>

  <main class="container">
    <article class="card">
      <h3>"<?= htmlspecialchars($cancion) ?>"</h3>
      <p class="artist">de <?= htmlspecialchars($artista) ?></p>
      <p><?= htmlspecialchars($motivo) ?></p>
    </article>
    <p style="margin-top:1rem;"><a href="index.php">⬅ Volver al menú</a></p>
  </main>
</body>
</html>

