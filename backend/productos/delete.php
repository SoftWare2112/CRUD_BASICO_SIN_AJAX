<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

require_once '../../includes/database/conexion.php';

if (!$conexion) {
    echo json_encode(['status' => 'error', 'message' => 'No se pudo conectar a la BD']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Método no permitido']);
    exit;
}

function eliminarProducto($conexion) {

    $claveProducto = $_POST['claveproducto'] ?? '';

    if (empty($claveProducto)) {
        echo json_encode(['status' => 'error', 'message' => 'No se recibió la clave del producto']);
        return;
    }

    $sql  = "DELETE FROM productos WHERE claveproducto = ?";
    $stmt = mysqli_prepare($conexion, $sql);

    if (!$stmt) {
        echo json_encode(['status' => 'error', 'message' => 'Error al preparar: ' . mysqli_error($conexion)]);
        return;
    }

    mysqli_stmt_bind_param($stmt, 's', $claveProducto);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['status' => 'success', 'message' => '¡Producto eliminado correctamente!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error al eliminar: ' . mysqli_stmt_error($stmt)]);
    }

    mysqli_stmt_close($stmt);
}

eliminarProducto($conexion);
