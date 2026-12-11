<?php
require 'config.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Privado</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 80px auto; width: 450px;">
    <h2>Panel Interno Confidencial</h2>
    <p>Sesión activa como: <b><?php echo htmlspecialchars($_SESSION['usuario']); ?></b></p>
    <p>Estudiante: Jean Alvarez | Matrícula: 2024-2412</p>
    <p>ID de sesión actual: <small><?php echo session_id(); ?></small></p>
    <a href="logout.php">Cerrar Sesión</a>
</body>
</html>
