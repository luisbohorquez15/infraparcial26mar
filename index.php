<?php
$host = "localhost";
$user = "root";
$pass = "Anasofia123!";
$db   = "dgame_engineers";
$con  = mysqli_connect($host, $user, $pass, $db);

if (!$con) { die("Error de conexión"); }

// Determinar qué consulta mostrar
$opcion = isset($_GET['ver']) ? $_GET['ver'] : 'productos';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Gestión - D'Game Engineers</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f8f9fa; padding: 40px; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        h1 { color: #007bff; text-align: center; margin-bottom: 30px; }
        .menu { display: flex; justify-content: center; gap: 15px; margin-bottom: 30px; }
        .menu a { text-decoration: none; padding: 10px 20px; background: #6c757d; color: white; border-radius: 5px; transition: 0.3s; }
        .menu a:hover { background: #007bff; }
        .menu a.active { background: #007bff; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px; border: 1px solid #dee2e6; text-align: left; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .badge { padding: 5px 10px; border-radius: 15px; font-size: 0.85em; background: #ffeeba; color: #856404; }
    </style>
</head>
<body>

<div class="container">
    <h1>D'Game Engineers - Panel de Consultas</h1>

    <div class="menu">
        <a href="?ver=productos" class="<?php echo $opcion=='productos'?'active':''; ?>">📦 Productos x Categoría</a>
        <a href="?ver=clientes" class="<?php echo $opcion=='clientes'?'active':''; ?>">👤 Clientes Registrados</a>
        <a href="?ver=stock" class="<?php echo $opcion=='stock'?'active':''; ?>">⚠️ Stock Bajo</a>
    </div>

    <?php if ($opcion == 'productos'): ?>
        <h2>Listado de Productos por Categoría</h2>
        <p>Muestra la relación entre las tablas <strong>productos</strong> y <strong>categorias</strong>.</p>
        <table>
            <tr><th>Producto</th><th>Precio</th><th>Categoría</th></tr>
            <?php
            $sql = "SELECT p.nombre, p.precio, c.nombre as cat 
                    FROM productos p 
                    INNER JOIN categorias c ON p.id_categoria = c.id";
            $res = mysqli_query($con, $sql);
            while($row = mysqli_fetch_assoc($res)) {
                echo "<tr><td>{$row['nombre']}</td><td>\${$row['precio']}</td><td>{$row['cat']}</td></tr>";
            }
            ?>
        </table>

    <?php elseif ($opcion == 'clientes'): ?>
        <h2>Directorio de Clientes Registrados</h2>
        <table>
            <tr><th>ID</th><th>Nombre</th><th>Correo Electrónico</th></tr>
            <?php
            $res = mysqli_query($con, "SELECT * FROM clientes");
            while($row = mysqli_fetch_assoc($res)) {
                echo "<tr><td>{$row['id']}</td><td>{$row['nombre']}</td><td>{$row['email']}</td></tr>";
            }
            ?>
        </table>

    <?php elseif ($opcion == 'stock'): ?>
        <h2>Alertas de Stock Bajo (< 15 unidades)</h2>
        <table>
            <tr><th>Producto</th><th>Cantidad Actual</th><th>Estado</th></tr>
            <?php
            $res = mysqli_query($con, "SELECT nombre, stock FROM productos WHERE stock < 15");
            while($row = mysqli_fetch_assoc($res)) {
                echo "<tr><td>{$row['nombre']}</td><td>{$row['stock']}</td><td><span class='badge'>Reabastecer</span></td></tr>";
            }
            ?>
        </table>
    <?php endif; ?>

</div>

</body>
</html>
