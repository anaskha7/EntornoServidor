<?php
$nombre = "Anas Kharbouch";
$rol = "Estudiante de Desarrollo Web";
$bio = "Apasionado por el diseño limpio, la programación en PHP y descubrir nuevas cafeterías donde trabajar con el portátil. Creo en el código claro, los pequeños detalles y el aprendizaje constante.";
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Perfil — Anas Kharbouch</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <header class="site-header">
    <h1>Perfil</h1>
  </header>

  <main class="container">
    <article class="card">
      <h3><?= htmlspecialchars($nombre) ?></h3>
      <p class="muted"><?= htmlspecialchars($rol) ?></p>
      <p><?= htmlspecialchars($bio) ?></p>
    </article>
    <p style="margin-top:1rem;"><a href="index.php">⬅ Volver al menú</a></p>
  </main>
</body>
</html>
