<?php
// Array de restaurantes
$restaurantes = ["Sumaq", "Attitude Banus", "La Proa de Bart", "Origen"];
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Listado Restaurantes</title>
</head>
<body>
  <h1>Selecciona un restaurante</h1>
  <ul>
    <?php foreach ($restaurantes as $nombre): ?>
      <li>
        <!-- Pasamos el nombre por parámetro GET en la URL -->
        <a href="reserva.php?restaurante=<?= urlencode($nombre) ?>"><?= htmlspecialchars($nombre) ?></a>
      </li>
    <?php endforeach; ?>
  </ul>

  <!-- Enlace para reservar en otro restaurante -->
  <p>¿No encuentras el tuyo? <a href="reserva.php">Haz una reserva en otro restaurante</a></p>
</body>
</html>