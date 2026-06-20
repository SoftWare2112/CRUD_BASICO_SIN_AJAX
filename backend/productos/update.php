<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

require_once '../../includes/database/conexion.php';

if (!$conexion) {
    echo json_encode(['status' => 'error', 'message' => 'No se pudo conectar a la BD']);
    exit;
}


function actualizarProducto($conexion) {

    $claveProducto  = $_POST['claveproducto']  ?? '';
    $nombreProducto = $_POST['nombreProducto'] ?? '';
    $precioProducto = $_POST['precioProducto'] ?? '';
    $descripcion    = $_POST['descripcion']    ?? '';


    $sql  = "UPDATE productos SET nombreProducto = ?, precioProducto = ?, descripcion = ? WHERE claveproducto = ?";
    $stmt = mysqli_prepare($conexion, $sql);

    if (!$stmt) {
        echo json_encode(['status' => 'error', 'message' => 'Error al preparar: ' . mysqli_error($conexion)]);
        return;
    }

    // s=nombreProducto, d=precioProducto, s=descripcion, s=claveProducto
    mysqli_stmt_bind_param($stmt, 'sdss', $nombreProducto, $precioProducto, $descripcion, $claveProducto);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['status' => 'success', 'message' => '¡Producto actualizado!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error al actualizar: ' . mysqli_stmt_error($stmt)]);
    }

    mysqli_stmt_close($stmt);
}

actualizarProducto($conexion);
