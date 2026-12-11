<?php
require 'config.php';

if (isset($_SESSION['usuario'])) {
    header("Location: panel.php");
    exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['usuario'] ?? '';
    $pass = $_POST['clave'] ?? '';

    if ($user === 'jean' && $pass === 'Itla2024!') {
        $_SESSION['usuario'] = $user;
        header("Location: panel.php");
        exit;
    } else {
        $error = "Credenciales inválidas";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Portal Interno - 2024-2412</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 80px auto; width: 320px;">
    <h2>Acceso al Sistema Interno</h2>
    <?php if ($error): ?>
        <p style="color: red;"><?php echo $error; ?></p>
    <?php endif; ?>
    <form method="POST">
        <label>Usuario:</label><br>
        <input type="text" name="usuario" required style="width: 100%; margin-bottom: 10px;"><br>
        <label>Contraseña:</label><br>
        <input type="password" name="clave" required style="width: 100%; margin-bottom: 10px;"><br>
        <button type="submit">Iniciar Sesión</button>
    </form>
</body>
</html>
