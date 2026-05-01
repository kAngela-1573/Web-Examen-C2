<?php
session_start();
require_once '../modelo/Database.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Obtener producto de la BD
    $sql = "SELECT * FROM productos WHERE id = $id";
    $resultado = mysqli_query($conexion, $sql);
    $producto = mysqli_fetch_assoc($resultado);
    
    if ($producto) {
        // Inicializar carrito si no existe
        if (!isset($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }
        
        // Si el producto ya está en el carrito, aumentar cantidad
        if (isset($_SESSION['carrito'][$id])) {
            $_SESSION['carrito'][$id]['cantidad']++;
        } else {
            // Agregar nuevo producto
            $_SESSION['carrito'][$id] = [
                'id' => $producto['id'],
                'nombre' => $producto['nombre'],
                'precio' => $producto['precio'],
                'imagen' => $producto['imagen'],
                'cantidad' => 1
            ];
        }
    }
}

// Redirigir de vuelta
header('Location: ' . $_SERVER['HTTP_REFERER'] ?? '../index.php');
exit;
?>