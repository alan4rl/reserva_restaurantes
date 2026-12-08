<?php
$restaurante = $_GET['restaurante'] ?? '';
$fecha = $_GET['fecha'] ?? '';
$personas = $_GET['personas'] ?? '';
$email = $_GET['email'] ?? '';
$nombre = $_GET['nombre'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Reserva Confirmada</title>
</head>
<body>
  <h1>Reserva Confirmada</h1>
  <p><strong>Restaurante:</strong> <?= htmlspecialchars($restaurante) ?></p>
  <p><strong>Fecha:</strong> <?= htmlspecialchars($fecha) ?></p>
  <p><strong>Personas:</strong> <?= htmlspecialchars($personas) ?></p>
  <p><strong>Correo electrónico:</strong> <?= htmlspecialchars($email) ?></p>
  <p><strong>Nombre de la reserva:</strong> <?= htmlspecialchars($nombre) ?></p>

  <br>
  <a href="reserva.php?restaurante=<?= urlencode($restaurante) ?>">Volver al formulario</a> |
  <a href="index.php">Volver al listado</a>
</body>
</html>