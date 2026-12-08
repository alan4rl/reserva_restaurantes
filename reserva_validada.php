<?php
if (!empty($_POST['restaurante']) && !empty($_POST['fecha']) && !empty($_POST['personas']) && !empty($_POST['email']) && !empty($_POST['nombre'])) {
    $restaurante = trim($_POST['restaurante']);
    $fecha = trim($_POST['fecha']);
    $personas = trim($_POST['personas']);
    $email = trim($_POST['email']);
    $nombre = trim($_POST['nombre']);

    $errores = [];

    // Validación nombre restaurante (letras, tildes, ñ y espacios)
    $patronNombre = '/^[a-zA-ZÁÉÍÓÚáéíóúÑñÜü\s]+$/u';
    if (!preg_match($patronNombre, $restaurante)) {
        $errores[] = "Nombre de restaurante no válido";
    }

    // Validación fecha
    $patronFecha = '/^\d{4}-\d{2}-\d{2}$/';
    if (!preg_match($patronFecha, $fecha) || !strtotime($fecha)) {
        $errores[] = "Fecha no válida";
    }

    // Validación número de personas (1 a 25)
    $patronPersonas = '/^(?:[1-9]|1[0-9]|2[0-5])$/';
    if (!preg_match($patronPersonas, $personas)) {
        $errores[] = "El número de personas debe estar entre 1 y 25";
    }

    // Validación correo electrónico
    $patronEmail = '/^[\w\.-]+@[\w\.-]+\.\w{2,}$/';
    if (!preg_match($patronEmail, $email)) {
        $errores[] = "Correo electrónico no válido";
    }

    // Validación nombre de la persona
    $patronNombrePersona = '/^[a-zA-ZÁÉÍÓÚáéíóúÑñÜü\s]+$/u';
    if (!preg_match($patronNombrePersona, $nombre)) {
        $errores[] = "Nombre de la reserva no válido";
    }

    if ($errores) {
        $mensaje = urlencode(implode(". ", $errores));
        header("Location: reserva.php?restaurante=" . urlencode($restaurante) . "&mensaje=$mensaje");
        exit;
    } else {
        header("Location: reserva_confirmada.php?restaurante=" . urlencode($restaurante) .
               "&fecha=" . urlencode($fecha) .
               "&personas=" . urlencode($personas) .
               "&email=" . urlencode($email) .
               "&nombre=" . urlencode($nombre));
        exit;
    }
} else {
    $restaurante = $_POST['restaurante'] ?? '';
    $mensaje = urlencode("Todos los campos son obligatorios");
    header("Location: reserva.php?restaurante=" . urlencode($restaurante) . "&mensaje=$mensaje");
    exit;
}
?>