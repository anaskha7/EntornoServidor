<?php
$sections = [
    ["file" => "sections/part1-profile.php", "title" => "Perfil",   "desc" => "Conóceme mejor", "class" => "perfil"],
    ["file" => "sections/part2-music.php",   "title" => "Música",   "desc" => "Lo que más escucho", "class" => "musica"],
    ["file" => "sections/part3-movies.php",  "title" => "Maratón",  "desc" => "Mis películas top", "class" => "pelis"],
    ["file" => "sections/part4-menu.php",    "title" => "Menú",     "desc" => "Mi plato favorito", "class" => "menu"],
    ["file" => "sections/part5-event.php",   "title" => "Evento",   "desc" => "Coste total", "class" => "evento"],
    ["file" => "sections/part6-travel.php",  "title" => "Viaje",    "desc" => "Mi próximo destino", "class" => "viaje"]
];
?>

<div class="menu-grid">
  <?php foreach ($sections as $section): ?>
    <button 
      class="menu-card <?= ($section['class']) ?>" 
      data-file="<?= ($section['file']) ?>">
      <h2><?= ($section['title']) ?></h2>
      <p><?= ($section['desc']) ?></p>
    </button>
  <?php endforeach; ?>
</div>
