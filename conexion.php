<?php
$host = "localhost";
$user = "root";  // Usuario por defecto en XAMPP
$pass = "";      // Contraseña vacía por defecto
$db = "off_beat"; // Nombre de la base de datos

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("❌ Error de conexión: " . $conn->connect_error);
} else {
    echo "✅ Conexión exitosa con la base de datos off_beat";
}
?>
