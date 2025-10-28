<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de sesión</title>
</head>

<body>
    <form action="registro.php" method="post">
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre"><br><br>

        <label for="apellido">Apellido:</label>
        <input type="text" id="apellido" name="apellido"><br><br>

        <label for="nacimiento">Fecha de Nacimiento:</label>
        <input type="date" id="nacimiento" name="nacimiento"><br><br>

        <label for="usuario">Usuario:</label>
        <input type="text" id="usuario" name="usuario" required><br><br>

        <label for="password">Contraseña:</label>
        <input type="password" id="password" name="password" required><br><br>

        <input type="submit" value="Iniciar sesión">
        <br>
        <?php echo '<a href="login.php?">Login</a>'; ?>
    </form>
</body>

</html>
<?php
try {
    $conn = new PDO('mysql:host=localhost;dbname=discografia;charset=utf8mb4', 'root', '');
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Falló la conexión: ' . $e->getMessage());
}

// Solo se ejecuta si el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = $_POST["usuario"] ?? null;
    $pass = $_POST["password"] ?? null;

    if ($usuario && $pass) {
        $hash = password_hash($pass, PASSWORD_DEFAULT);

        try {
            $consulta = $conn->prepare('INSERT INTO tabla_usuarios (usuario, password) VALUES (?, ?)');
            $consulta->bindParam(1, $usuario);
            $consulta->bindParam(2, $hash);
            $consulta->execute();
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            echo "Error al insertar: " . $e->getMessage();
        }
    } else {
        echo "Por favor, rellena todos los campos.";
    }
}
?>
