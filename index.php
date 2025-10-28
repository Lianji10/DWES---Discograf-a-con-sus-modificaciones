<?php
try {
    $conn = new PDO('mysql:host=localhost;dbname=discografia;charset=utf8mb4', 'root', '');
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Falló de conexión: ' . $e->getMessage());
}

if (!isset($_SESSION["usuarios"])){
    header("Location: login.php");
    exit;
}

$resultado = $conn->query('SELECT titulo, codigo FROM album;');

while ($registro = $resultado->fetch(PDO::FETCH_ASSOC)) {
    echo '<p>';
    echo '<a href="canciones.php?cod=' . htmlspecialchars($registro["codigo"]) . '">';
    echo 'Título: ' . htmlspecialchars($registro["titulo"]);
    echo '</a> | ';
    echo '<a href="eliminarAlbum.php?cod=' . htmlspecialchars($registro["codigo"]) . '">🗑️</a>';
    echo '</p>';
}
?>
<br>
<hr>
<a href="añadirAlbum.php">Añadir un álbum</a><br>
