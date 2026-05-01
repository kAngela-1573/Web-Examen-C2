<?php

require_once '../modelo/Database.php';
require_once 'auth.php';

// Verificar que esté logueado
if (!estaLogueado()) {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';

// Obtener datos del usuario
$id = $_SESSION['usuario_id'];
$sql = "SELECT * FROM usuarios WHERE id = $id";
$resultado = mysqli_query($conexion, $sql);
$usuario = mysqli_fetch_assoc($resultado);

// Actualizar perfil
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $email = mysqli_real_escape_string($conexion, $_POST['email']);
    
    // Verificar si el email ya existe (excepto el propio)
    $check = mysqli_query($conexion, "SELECT id FROM usuarios WHERE email = '$email' AND id != $id");
    if (mysqli_num_rows($check) > 0) {
        $error = "Este email ya está en uso.";
    } else {
        // Manejar imagen
        $imagen = $usuario['imagen'] ?? 'default.png';
        
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
            $permitidos = ['image/jpeg', 'image/png', 'image/gif'];
            $tipo = $_FILES['imagen']['type'];
            
            if (in_array($tipo, $permitidos)) {
                // Eliminar imagen anterior si no es default y es un archivo
                if ($imagen != 'default.png' && is_file('../uploads/' . $imagen)) {
                    unlink('../uploads/' . $imagen);
                }
                
                $ext = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
                $imagen = time() . '_' . uniqid() . '.' . $ext;
                move_uploaded_file($_FILES['imagen']['tmp_name'], '../uploads/' . $imagen);
            }
        }
        
        // Actualizar base de datos
        $sql = "UPDATE usuarios SET nombre = '$nombre', email = '$email', imagen = '$imagen' WHERE id = $id";
        
        if (mysqli_query($conexion, $sql)) {
            $_SESSION['usuario_nombre'] = $nombre;
            $_SESSION['usuario_imagen'] = $imagen;
            $success = "¡Perfil actualizado correctamente!";
            // Refrescar datos
            $usuario['nombre'] = $nombre;
            $usuario['email'] = $email;
            $usuario['imagen'] = $imagen;
        } else {
            $error = "Error al actualizar: " . mysqli_error($conexion);
        }
    }
    
    // Cambiar contraseña (opcional)
    if (!empty($_POST['new_password'])) {
        if ($_POST['new_password'] === $_POST['confirm_password']) {
            if (strlen($_POST['new_password']) >= 6) {
                $password_hash = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
                mysqli_query($conexion, "UPDATE usuarios SET password = '$password_hash' WHERE id = $id");
                $success .= " Contraseña actualizada.";
            } else {
                $error = "La contraseña debe tener al menos 6 caracteres.";
            }
        } else {
            $error = "Las contraseñas no coinciden.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - Zay Shop</title>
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
    <!-- Logo de la Tienda -->
    <div class="container pt-4">
        <div class="text-center">
            <a href="../index.php" class="tienda-logo text-decoration-none d-inline-block">
                <i class="fas fa-store logo-icono d-block mb-2"></i>
                <span class="logo-texto">Zay Shop</span>
            </a>
            <p class="text-muted small mt-1">Mi Perfil</p>
        </div>
    </div>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body p-5">
                        <h2 class="text-center mb-4">👤 Mi Perfil</h2>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success"><?php echo $success; ?></div>
                        <?php endif; ?>
                        
                        <div class="text-center mb-4">
                            <img src="../uploads/<?php echo $usuario['imagen'] ?? 'default.png'; ?>" 
                                 class="rounded-circle" width="120" height="120"
                                 style="object-fit: cover; border: 4px solid #59ab6e;">
                            <h4 class="mt-2"><?php echo $usuario['nombre']; ?></h4>
                            <span class="badge bg-<?php echo $usuario['rol'] == 'admin' ? 'danger' : 'primary'; ?>">
                                <?php echo $usuario['rol']; ?>
                            </span>
                        </div>
                        
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Cambiar Foto</label>
                                <input type="file" name="imagen" class="form-control" accept="image/*">
                            </div>
                            
                            <div class="mb-3">
                                <label>Nombre</label>
                                <input type="text" name="nombre" class="form-control" 
                                       value="<?php echo $usuario['nombre']; ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" 
                                       value="<?php echo $usuario['email']; ?>" required>
                            </div>
                            
                            <hr>
                            <h6>Cambiar Contraseña (opcional)</h6>
                            
                            <div class="mb-3">
                                <label>Nueva Contraseña</label>
                                <input type="password" name="new_password" class="form-control" 
                                       placeholder="Dejar vacío para no cambiar">
                            </div>
                            
                            <div class="mb-4">
                                <label>Confirmar Nueva Contraseña</label>
                                <input type="password" name="confirm_password" class="form-control" 
                                       placeholder="Repite la contraseña">
                            </div>
                            
                            <button type="submit" class="btn btn-success w-100 btn-lg">
                                💾 Guardar Cambios
                            </button>
                        </form>
                        
                        <!-- BOTÓN ELIMINAR CUENTA (SIMPLE Y FUNCIONAL) -->
                        <hr>
                        <div class="text-center mt-4">
                            <a href="eliminar_cuenta.php" 
                               class="btn btn-outline-danger"
                               onclick="return confirm('⚠️ ¿Estás seguro de eliminar tu cuenta?\n\nEsta acción NO se puede deshacer.\nTodos tus datos y pedidos serán borrados permanentemente.')">
                                🗑️ Eliminar Mi Cuenta
                            </a>
                        </div>
                        
                        <div class="text-center mt-3">
                            <a href="../index.php">← Volver a la tienda</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="../vista/js/bootstrap.bundle.min.js"></script>
</body>
</html>