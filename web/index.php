<?php
// Activar reporte de errores
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = 'db'; // Nombre del servicio en docker-compose
$user = 'user';
$password = 'password';
$db = 'mi_base_datos';

try {
    $conn = new mysqli($host, $user, $password, $db);
    echo "<h1>¡Éxito!</h1>";
    echo "Conectado a MariaDB: " . $conn->server_info;
} catch (mysqli_sql_exception $e) {
    echo "<h1>Error Fatal</h1>";
    echo "No se pudo conectar. <br>";
    echo "Mensaje: " . $e->getMessage();
}
?>