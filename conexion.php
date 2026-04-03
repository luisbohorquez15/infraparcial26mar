<?php
$host = "localhost";
$user = "root";
$pass = "anasofialuis"; // 
$db   = "dgame_engineers";

$conexion = mysqli_connect($host, $user, $pass, $db);

if (!$conexion) {
    echo "<h1>Error de conexión:</h1> " . mysqli_connect_error();
} else {
    echo "<h1>¡Conexión exitosa a MariaDB!</h1>";
    echo "<p>Servidor: 192.168.56.118</p>";
}
?>
