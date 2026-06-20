<?php
require_once 'includes/database/conexion.php';

function obtenerProductos($conexion) {
    $query = "SELECT claveproducto, nombreProducto, precioProducto, descripcion
              FROM productos
              ORDER BY nombreproducto ASC";
   
    $resultado = mysqli_query($conexion, $query);
    $productos = [];
   
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $productos[] = $fila;
    }
   
    return $productos;
}
?>