<?php
$restaurante = $_GET['restaurante'] ?? '';
$fecha = $_GET['fecha'] ?? '';
$personas = $_GET['personas'] ?? '';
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
</body>
</html>