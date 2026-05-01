<?php

session_start();

// Verificar que esté logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../users/login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito - Zay Shop</title>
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
        .tabla-carrito td { vertical-align: middle; }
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
        <div class="card shadow">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="mb-0">🛒 Mi Carrito</h2>
                    <div>
                        <a href="../index.php" class="btn btn-outline-success me-2">Seguir Comprando</a>
                        <?php if (!empty($_SESSION['carrito'])): ?>
                            <a href="vaciar.php?confirmar=si" class="btn btn-outline-danger" 
                               onclick="return confirm('¿Vaciar carrito?')">🗑️ Vaciar</a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php if (empty($_SESSION['carrito'])): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-shopping-cart text-muted" style="font-size: 80px;"></i>
                        <h3 class="mt-3 text-muted">Tu carrito está vacío</h3>
                        <p>Agrega productos desde la tienda</p>
                        <a href="../shop.php" class="btn btn-success btn-lg">Ver Productos</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table tabla-carrito">
                            <thead class="table-dark">
                                <tr>
                                    <th>Producto</th>
                                    <th>Precio</th>
                                    <th>Cantidad</th>
                                    <th>Subtotal</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $total = 0;
                                foreach ($_SESSION['carrito'] as $item): 
                                    $subtotal = $item['precio'] * $item['cantidad'];
                                    $total += $subtotal;
                                ?>
                                <tr>
                                    <td><?php echo $item['nombre']; ?></td>
                                    <td>S/ <?php echo number_format($item['precio'], 2); ?></td>
                                    <td><?php echo $item['cantidad']; ?></td>
                                    <td>S/ <?php echo number_format($subtotal, 2); ?></td>
                                    <td>
                                        <a href="quitar.php?id=<?php echo $item['id']; ?>" 
                                           class="btn btn-danger btn-sm">✕</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr class="fw-bold fs-5">
                                    <td colspan="3" class="text-end">Total:</td>
                                    <td>S/ <?php echo number_format($total, 2); ?></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <div class="text-end mt-3">
                        <a href="comprar.php" class="btn btn-success btn-lg px-5">
                            💳 Proceder al Pago
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script src="../vista/js/bootstrap.bundle.min.js"></script>
</body>
</html>