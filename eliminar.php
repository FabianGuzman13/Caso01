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
    if (isset($_POST['eliminar_todas'])) {
        $sql = "DELETE FROM ventas";
        if ($conn->query($sql) === TRUE) {
            $affected_rows = $conn->affected_rows;
            echo json_encode(['exito' => true, 'mensaje' => 'Todas las ventas han sido eliminadas. Filas afectadas: ' . $affected_rows]);
        } else {
            echo json_encode(['exito' => false, 'mensaje' => 'Error al eliminar las ventas: ' . $conn->error]);
        }
    } else {
        echo json_encode(['exito' => false, 'mensaje' => 'Parámetro eliminar_todas no encontrado']);
    }
    $conn->close();
    exit;
}

// Si no es POST, mostrar mensaje de error
echo json_encode(['exito' => false, 'mensaje' => 'Método no permitido. Método recibido: ' . $_SERVER['REQUEST_METHOD']]);
?>