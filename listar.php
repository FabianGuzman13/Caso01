<?php
$servidor = "localhost";
$usuario = "root";
$password = "";
$bd = "ventas_db";

$conn = new mysqli($servidor, $usuario, $password, $bd);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$sql = "SELECT id, cliente, producto, cantidad, precio, total FROM ventas ORDER BY id DESC";
$result = $conn->query($sql);

if (!$result) {
    die("Error en la consulta: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Ventas</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .total-ventas {
            margin-top: 20px;
            font-weight: bold;
            font-size: 18px;
        }
    </style>
</head>
<body>
    <div class="contenedor">
        <h1>Listado de Ventas</h1>

        <?php
        if ($result->num_rows > 0) {
            echo "<table>";
            echo "<tr><th>ID</th><th>Cliente</th><th>Producto</th><th>Cantidad</th><th>Precio Unitario</th><th>Total</th></tr>";

            $total_general = 0;
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["id"] . "</td>";
                echo "<td>" . htmlspecialchars($row["cliente"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["producto"]) . "</td>";
                echo "<td>" . $row["cantidad"] . "</td>";
                echo "<td>$" . number_format($row["precio"], 2) . "</td>";
                echo "<td>$" . number_format($row["total"], 2) . "</td>";
                echo "</tr>";
                $total_general += $row["total"];
            }
            echo "</table>";
            echo "<div class='total-ventas'>Total General: $" . number_format($total_general, 2) . "</div>";
        } else {
            echo "<p>No hay ventas registradas.</p>";
        }

        $conn->close();
        ?>

        <br>
        <a href="index.html">Volver al Sistema de Ventas</a>
    </div>
</body>
</html>