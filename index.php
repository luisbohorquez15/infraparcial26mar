<?php
// Configuración de conexión
$host = "localhost";
$user = "root";
$pass = "anasofialuis"; // <--- CAMBIA ESTO
$db   = "dgame_engineers";

$conexion = mysqli_connect($host, $user, $pass, $db);

if (!$conexion) {
    die("<div style='color:red;'>Error de conexión: " . mysqli_connect_error() . "</div>");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Administrativo - DGAME Engineers</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        h1 { color: #333; text-align: center; }
        table { width: 80%; margin: 20px auto; border-collapse: collapse; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .status { font-weight: bold; color: green; text-align: center; }
    </style>
</head>
<body>

    <h1>Sistema de Inventario - DGAME Engineers</h1>
    <p class="status">Conexión a Base de Datos: EXITOSA (IP: 192.168.56.118)</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre del Producto</th>
                <th>Precio (USD)</th>
                <th>Stock Actual</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT id, nombre, precio, stock FROM productos";
            $result = mysqli_query($conexion, $query);

            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['nombre'] . "</td>";
                echo "<td>$" . number_format($row['precio'], 2) . "</td>";
                echo "<td>" . $row['stock'] . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>
