<?php
$servername = "db";
$username = "testuser";
$password = "testpass";
$database = "testdb";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $database);

// Comprobar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

echo "¡Conectado correctamente a la base de datos!";

// Consulta de prueba
$result = $conn->query("SELECT NOW() as now");
$row = $result->fetch_assoc();
echo "<br>Hora actual en DB: " . $row['now'];

$conn->close();
?>
