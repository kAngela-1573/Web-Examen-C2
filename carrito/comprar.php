<?php

session_start();
require_once '../modelo/Database.php';
require_once '../users/auth.php';


// Verificar que esté logueado
if (!estaLogueado()) {
    header('Location: ../users/login.php');
    exit;
}

// Verificar que el carrito no esté vacío
if (empty($_SESSION['carrito'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario_id = $_SESSION['usuario_id'];
    $total = 0;
    
    // Calcular total
    foreach ($_SESSION['carrito'] as $producto) {
        $total += $producto['precio'] * $producto['cantidad'];
    }
    
    // Insertar pedido
    $sql = "INSERT INTO pedidos (usuario_id, total, estado) VALUES ($usuario_id, $total, 'completado')";
    
    if (mysqli_query($conexion, $sql)) {
        $pedido_id = mysqli_insert_id($conexion);
        
        // Insertar detalle del pedido
        foreach ($_SESSION['carrito'] as $producto) {
            $producto_id = $producto['id'];
            $cantidad = $producto['cantidad'];
            $precio = $producto['precio'];
            
            $sql_detalle = "INSERT INTO detalle_pedidos (pedido_id, producto_id, cantidad, precio) 
                           VALUES ($pedido_id, $producto_id, $cantidad, $precio)";
            mysqli_query($conexion, $sql_detalle);
        }
        
        // Vaciar carrito
        $_SESSION['carrito'] = [];
        $success = true;
    } else {
        $error = "Error al procesar la compra: " . mysqli_error($conexion);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprar - Zay Shop</title>
    <link rel="stylesheet" href="../vista/css/bootstrap.min.css">
    <link rel="stylesheet" href="../vista/css/templatemo.css">
    <link rel="stylesheet" href="../vista/css/fontawesome.min.css">
    <style>
        body { background: linear-gradient(135deg, #e9eef5 0%, #d5e0d0 100%); min-height: 100vh; }
        .tienda-logo { transition: transform 0.3s ease; }
        .tienda-logo:hover { transform: scale(1.1); }
        .logo-texto { color: #59ab6e; font-weight: 600; font-size: 28px; text-decoration: none; }
        .logo-texto:hover { color: #4a9e5e; }
        .logo-icono { font-size: 50px; color: #59ab6e; }
    </style>
</head>
<body>
    <!-- Logo -->
    <div class="container pt-4">
        <div class="text-center">
            <a href="../index.php" class="tienda-logo text-decoration-none d-inline-block">
                <i class="fas fa-store logo-icono d-block mb-2"></i>
                <span class="logo-texto">Zay Shop</span>
            </a>
        </div>
    </div>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <?php if (isset($success)): ?>
                    <div class="card shadow text-center">
                        <div class="card-body p-5">
                            <i class="fas fa-check-circle text-success" style="font-size: 80px;"></i>
                            <h2 class="mt-3">¡Compra Exitosa!</h2>
                            <p class="text-muted">Tu pedido ha sido registrado correctamente.</p>
                            <div class="mt-4">
                                <a href="../index.php" class="btn btn-success btn-lg">Seguir Comprando</a>
                            </div>
                        </div>
                    </div>
                <?php elseif (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php else: ?>
                    <div class="card shadow">
                        <div class="card-body p-5">
                            <h3 class="text-center mb-4">🛒 Resumen de Compra</h3>
                            
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Producto</th>
                                        <th>Cant.</th>
                                        <th>Precio</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $total = 0;
                                    foreach ($_SESSION['carrito'] as $producto): 
                                        $subtotal = $producto['precio'] * $producto['cantidad'];
                                        $total += $subtotal;
                                    ?>
                                    <tr>
                                        <td><?php echo $producto['nombre']; ?></td>
                                        <td><?php echo $producto['cantidad']; ?></td>
                                        <td>S/ <?php echo number_format($producto['precio'], 2); ?></td>
                                        <td>S/ <?php echo number_format($subtotal, 2); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="fw-bold">
                                        <td colspan="3" class="text-end">Total:</td>
                                        <td>S/ <?php echo number_format($total, 2); ?></td>
                                    </tr>
                                </tfoot>
                            </table>
                            
                            <form method="POST">
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-success btn-lg">
                                        ✅ Confirmar Compra
                                    </button>
                                    <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>