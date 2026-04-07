<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 0);

$servidor = "localhost";
$usuario = "root";
$password = "";
$bd = "ventas_db";

$conn = new mysqli($servidor, $usuario, $password, $bd);

if ($conn->connect_error) {
    echo json_encode(['exito' => false, 'mensaje' => 'Error de conexión: ' . $conn->connect_error]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cliente = $_POST['cliente'] ?? '';
    $producto = $_POST['producto'] ?? '';
    $cantidad = $_POST['cantidad'] ?? '';
    $precio = $_POST['precio'] ?? '';
    $total = $_POST['total'] ?? '';
    
    if (empty($cliente) || empty($producto) || empty($cantidad) || empty($precio)) {
        echo json_encode(['exito' => false, 'mensaje' => 'Campos incompletos']);
        exit;
    }
    
    $cantidad = intval($cantidad);
    $precio = floatval($precio);
    $total = floatval($total);
    
    if ($cantidad < 0 || $precio < 0) {
        echo json_encode(['exito' => false, 'mensaje' => 'No se permiten valores negativos']);
        exit;
    }
    
    $sql = "INSERT INTO ventas (cliente, producto, cantidad, precio, total) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        echo json_encode(['exito' => false, 'mensaje' => 'Error en la consulta: ' . $conn->error]);
        exit;
    }
    
    $stmt->bind_param("ssidd", $cliente, $producto, $cantidad, $precio, $total);
    
    if ($stmt->execute()) {
        echo json_encode(['exito' => true, 'mensaje' => 'Venta registrada correctamente']);
    } else {
        echo json_encode(['exito' => false, 'mensaje' => 'Error al guardar la venta: ' . $stmt->error]);
    }
    
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['exito' => false, 'mensaje' => 'Método no permitido']);
}
?>
