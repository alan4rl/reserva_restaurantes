<?php
$nombreRestaurante = $_GET['restaurante'] ?? '';
$editable = empty($nombreRestaurante);
$mensaje = $_GET['mensaje'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Formulario Reserva</title>
</head>
<body>
  <h1>Reserva de Restaurante</h1>
  <?php if ($mensaje): ?>
    <p style="color:red;"><strong><?= htmlspecialchars($mensaje) ?></strong></p>
  <?php endif; ?>
  <form action="reserva_validada.php" method="POST">
    <label>Restaurante:</label>
    <input type="text" name="restaurante" value="<?= htmlspecialchars($nombreRestaurante) ?>" <?= $editable ? '' : 'readonly' ?> required><br><br>

    <label>Fecha:</label>
    <input type="date" name="fecha" required><br><br>

    <label>Nº Personas:</label>
    <input type="number" name="personas" min="1" max="25" required><br><br>

    <label>Correo electrónico:</label>
    <input type="email" name="email" required><br><br>

    <label>Nombre de la reserva:</label>
    <input type="text" name="nombre" required><br><br>

    <input type="submit" value="Reservar">
  </form>
</body>
</html>