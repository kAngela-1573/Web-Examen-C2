<?php
session_start();
require_once '../modelo/Database.php';
require_once 'auth.php';

// Verificar que esté logueado
if (!estaLogueado()) {
    header('Location: login.php');
    exit;
}

$id = $_SESSION['usuario_id'];

// Eliminar pedidos del usuario
mysqli_query($conexion, "DELETE FROM detalle_pedidos WHERE pedido_id IN (SELECT id FROM pedidos WHERE usuario_id = $id)");
mysqli_query($conexion, "DELETE FROM pedidos WHERE usuario_id = $id");

// Eliminar usuario
mysqli_query($conexion, "DELETE FROM usuarios WHERE id = $id");

// Destruir sesión
session_destroy();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cuenta Eliminada - Zay Shop</title>
    <link rel="stylesheet" href="../vista/css/bootstrap.min.css">
    <link rel="stylesheet" href="../vista/css/fontawesome.min.css">
    <style>
        body { background: linear-gradient(135deg, #e9eef5 0%, #d5e0d0 100%); min-height: 100vh; }
        .tienda-logo { transition: transform 0.3s ease; }
        .tienda-logo:hover { transform: scale(1.1); }
        .logo-texto { color: #59ab6e; font-weight: 600; font-size: 28px; text-decoration: none; }
        .logo-icono { font-size: 50px; color: #59ab6e; }
    </style>
</head>
<body>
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
            <div class="col-md-5">
                <div class="card shadow text-center">
                    <div class="card-body p-5">
                        <i class="fas fa-check-circle text-success" style="font-size: 80px;"></i>
                        <h2 class="mt-3">Cuenta Eliminada</h2>
                        <p class="text-muted">Tu cuenta ha sido eliminada permanentemente.</p>
                        <p>¡Te esperamos de vuelta pronto!</p>
                        <a href="../index.php" class="btn btn-success btn-lg mt-3">Volver a la Tienda</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>