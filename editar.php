<?php
$servidor = "localhost";
$usuario = "root";
$password = "";
$bd = "ventas_db";

$conn = new mysqli($servidor, $usuario, $password, $bd);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$mensaje = "";
$venta = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['buscar'])) {
        $id = intval($_POST['id_buscar']);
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
    } elseif (isset($_POST['actualizar'])) {
        $id = intval($_POST['id']);
        $cliente = $_POST['cliente'];
        $producto = $_POST['producto'];
        $cantidad = intval($_POST['cantidad']);
        $precio = floatval($_POST['precio']);
        $total = $cantidad * $precio;

        if ($cantidad < 0 || $precio < 0) {
            $mensaje = "No se permiten valores negativos.";
        } else {
            $sql = "UPDATE ventas SET cliente = ?, producto = ?, cantidad = ?, precio = ?, total = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssiddi", $cliente, $producto, $cantidad, $precio, $total, $id);
            if ($stmt->execute()) {
                $mensaje = "Venta actualizada correctamente.";
                $venta = null;
            } else {
                $mensaje = "Error al actualizar: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Venta</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <h1>Editar Venta</h1>

        <?php if ($mensaje): ?>
            <p style="color: <?php echo strpos($mensaje, 'Error') === false ? 'green' : 'red'; ?>;"><?php echo $mensaje; ?></p>
        <?php endif; ?>

        <form method="POST">
            <label>ID de la Venta:</label>
            <input type="number" name="id_buscar" required>
            <button type="submit" name="buscar">Buscar Venta</button>
        </form>

        <?php if ($venta): ?>
            <h2>Editar Venta ID: <?php echo $venta['id']; ?></h2>
            <form method="POST">
                <input type="hidden" name="id" value="<?php echo $venta['id']; ?>">
                <label>Cliente:</label>
                <input type="text" name="cliente" value="<?php echo htmlspecialchars($venta['cliente']); ?>" required>
                <label>Producto:</label>
                <input type="text" name="producto" value="<?php echo htmlspecialchars($venta['producto']); ?>" required>
                <label>Cantidad:</label>
                <input type="number" name="cantidad" value="<?php echo $venta['cantidad']; ?>" step="0.01" required>
                <label>Precio Unitario:</label>
                <input type="number" name="precio" value="<?php echo $venta['precio']; ?>" step="0.01" required>
                <button type="submit" name="actualizar">Actualizar Venta</button>
            </form>
        <?php endif; ?>

        <br>
        <a href="index.html">Volver al Sistema de Ventas</a>
    </div>
</body>
</html>