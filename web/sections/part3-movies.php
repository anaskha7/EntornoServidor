<?php
$peliculas = [
  ["Inception", 148],
  ["Interstellar", 169],
  ["The Matrix", 136],
  ["Whiplash", 107]
];
$totalHoras = array_sum(array_column($peliculas, 1)) / 60;
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Maratón de Películas — Anas Kharbouch</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <header class="site-header">
    <h1>Maratón de Películas</h1>
  </header>

  <main class="container">
    <p>Plan: un maratón de <strong><?= count($peliculas) ?></strong> películas con un total aproximado de <strong><?= round($totalHoras,1) ?></strong> horas de cine intenso.</p>
    <table class="table">
      <thead>
        <tr>
          <th>#</th>
          <th>Título</th>
          <th>Duración</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($peliculas as $i => $p): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td><?= ($p[0]) ?></td>
            <td><?= $p[1] ?> min</td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <p style="margin-top:1rem;"><a href="index.php">⬅ Volver al menú</a></p>
  </main>
</body>
</html>
