<?php
// users/login.php
session_start();
require_once '../modelo/Database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conexion, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM usuarios WHERE email = '$email'";
    $resultado = mysqli_query($conexion, $sql);
    
    if ($usuario = mysqli_fetch_assoc($resultado)) {
        if (password_verify($password, $usuario['password'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['usuario_rol'] = $usuario['rol'];
            $_SESSION['usuario_imagen'] = $usuario['imagen'];
            header('Location: ../index.php');
            exit;
        } else {
            $error = "Contraseña incorrecta";
        }
    } else {
        $error = "Usuario no encontrado";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Zay Shop</title>
    <link rel="stylesheet" href="../vista/css/bootstrap.min.css">
    <link rel="stylesheet" href="../vista/css/templatemo.css">
    <link rel="stylesheet" href="../vista/css/fontawesome.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #e9eef5 0%, #d5e0d0 100%);
            min-height: 100vh;
        }
        .tienda-logo {
            transition: transform 0.3s ease;
        }
        .tienda-logo:hover {
            transform: scale(1.1);
        }
        .logo-texto {
            color: #59ab6e;
            font-weight: 600;
            font-size: 28px;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        .logo-texto:hover {
            color: #4a9e5e;
        }
        .logo-icono {
            font-size: 50px;
            color: #59ab6e;
        }
    </style>
</head>
<body>
    <!-- Logo de la Tienda (visible siempre) -->
    <div class="container pt-4">
        <div class="text-center">
            <a href="../index.php" class="tienda-logo text-decoration-none d-inline-block">
                <i class="fas fa-store logo-icono d-block mb-2"></i>
                <span class="logo-texto">Zay Shop</span>
            </a>
            <p class="text-muted small mt-1">Tienda de Ropa Online</p>
        </div>
    </div>

    <!-- Formulario de Login -->
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow">
                    <div class="card-body p-5">
                        <h4 class="text-center mb-4">🔐 Iniciar Sesión</h4>
                        
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email" name="email" class="form-control" placeholder="correo@ejemplo.com" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Contraseña</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" name="password" class="form-control" placeholder="Tu contraseña" required>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-success w-100 btn-lg">
                                <i class="fas fa-sign-in-alt me-2"></i>Ingresar
                            </button>
                        </form>
                        
                        <div class="text-center mt-3">
                            <p>¿No tienes cuenta? <a href="register.php" class="fw-bold">Regístrate aquí</a></p>
                        </div>
                        
                        <hr>
                        
                        <div class="text-center">
                            <small class="text-muted">Credenciales de prueba:</small><br>
                            <small>🔑 <strong>Admin:</strong> admin@zay.com / admin123</small><br>
                            <small>👤 <strong>Cliente:</strong> cliente@demo.com / cliente123</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="../vista/js/bootstrap.bundle.min.js"></script>
</body>
</html> 