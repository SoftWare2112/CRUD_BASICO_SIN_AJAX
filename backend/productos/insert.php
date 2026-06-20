<?php
ini_set('display_errors', 0);
error_reporting(0);
header('Content-Type: application/json');


require_once '../../includes/database/conexion.php';


function insertarDatos($conexion) {

    $claveProducto  = $_POST['claveproducto']  ?? '';
    $nombreProducto = $_POST['nombreProducto'] ?? '';
    $precioProducto = $_POST['precioProducto'] ?? '';
    $descripcion    = $_POST['descripcion']    ?? '';


    // Preparamos la consulta con mysqli
    $sql  = "INSERT INTO productos (claveproducto, nombreProducto, precioProducto, descripcion) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conexion, $sql);

    if (!$stmt) {
        echo json_encode(['status' => 'error', 'message' => 'Error al preparar: ' . mysqli_error($conexion)]);
        return;
    }

    // Enlazamos los parámetros: s=string, d=decimal
    // s = string, i = integer, d = double/decimal
    mysqli_stmt_bind_param($stmt, 'ssds', $claveProducto, $nombreProducto, $precioProducto, $descripcion);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['status' => 'success', 'message' => '¡Producto registrado!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error al insertar: ' . mysqli_stmt_error($stmt)]);
    }

    mysqli_stmt_close($stmt);
}

insertarDatos($conexion);


