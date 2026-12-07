<?php
if (!empty($_POST['restaurante']) && !empty($_POST['fecha']) && !empty($_POST['personas'])) {
    $restaurante = $_POST['restaurante'];
    $fecha = $_POST['fecha'];
    $personas = $_POST['personas'];

    $errores = [];

    // Validación nombre restaurante
    $patronNombre = '/^[a-zA-Z\s]+$/u';
    if (!preg_match($patronNombre, $restaurante)) {
        $errores[] = "Nombre de restaurante no válido";
    }

    // Validación fecha
    $patronFecha = '/^\d{4}-\d{2}-\d{2}$/';
    if (!preg_match($patronFecha, $fecha) || !strtotime($fecha)) {
        $errores[] = "Fecha no válida";
    }

    // Validación número de personas
    $patronPersonas = '/^(?:[1-9]|1[0-9]|25)$/';
    if (!preg_match($patronPersonas, $personas)) {
        $errores[] = "El número de personas debe estar entre 1 y 25";
    }

    if ($errores) {
        $mensaje = urlencode(implode(". ", $errores));
        header("Location: reserva.php?restaurante=" . urlencode($restaurante) . "&mensaje=$mensaje");
        exit;
    } else {
        header("Location: reserva_confirmada.php?restaurante=" . urlencode($restaurante) . "&fecha=$fecha&personas=$personas");
        exit;
    }
} else {
    $mensaje = "Todos los campos son obligatorios";
    header("Location: reserva.php?mensaje=" . urlencode($mensaje));
    exit;
}
?>
