<?php
$servidor = "localhost";
$usuario = "root";
$password = "";
$bd = "ventas_db";

$conn = new mysqli($servidor, $usuario, $password, $bd);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$venta = null;
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_mostrar'])) {
    $id = intval($_POST['id_mostrar']);
    $sql = "SELECT * FROM ventas WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $venta = $result->fetch_assoc();
    } else {
        $mensaje = "Venta no encontrada.";
    }
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mostrar Venta</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .detalle-venta {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
        }
        .detalle-item {
            margin-bottom: 10px;
        }
        .detalle-label {
            font-weight: bold;
            display: inline-block;
            width: 150px;
        }
    </style>
</head>
<body>
    <div class="contenedor">
        <h1>Mostrar Detalles de Venta</h1>

        <form method="POST">
            <label>ID de la Venta:</label>
            <input type="number" name="id_mostrar" required>
            <button type="submit">Mostrar Venta</button>
        </form>

        <?php if ($mensaje): ?>
            <p style="color: red; margin-top: 20px;"><?php echo $mensaje; ?></p>
        <?php endif; ?>

        <?php if ($venta): ?>
            <div class="detalle-venta">
                <h2>Detalles de la Venta ID: <?php echo $venta['id']; ?></h2>
                <div class="detalle-item">
                    <span class="detalle-label">Cliente:</span>
                    <?php echo htmlspecialchars($venta['cliente']); ?>
                </div>
                <div class="detalle-item">
                    <span class="detalle-label">Producto:</span>
                    <?php echo htmlspecialchars($venta['producto']); ?>
                </div>
                <div class="detalle-item">
                    <span class="detalle-label">Cantidad:</span>
                    <?php echo $venta['cantidad']; ?>
                </div>
                <div class="detalle-item">
                    <span class="detalle-label">Precio Unitario:</span>
                    $<?php echo number_format($venta['precio'], 2); ?>
                </div>
                <div class="detalle-item">
                    <span class="detalle-label">Total:</span>
                    $<?php echo number_format($venta['total'], 2); ?>
                </div>
            </div>
        <?php endif; ?>

        <br>
        <a href="index.html">Volver al Sistema de Ventas</a>
    </div>
</body>
</html>