<?php

session_start();
require_once '../modelo/Database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $email = mysqli_real_escape_string($conexion, $_POST['email']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    
    // Validaciones
    if (empty($nombre) || empty($email) || empty($password)) {
        $error = "Todos los campos son obligatorios.";
    } elseif ($password !== $password_confirm) {
        $error = "Las contraseñas no coinciden.";
    } elseif (strlen($password) < 6) {
        $error = "La contraseña debe tener al menos 6 caracteres.";
    } else {
        // Verificar si el email ya existe
        $check = mysqli_query($conexion, "SELECT id FROM usuarios WHERE email = '$email'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Este email ya está registrado.";
        } else {
            // Subir imagen de perfil (opcional)
            $imagen = 'default.png';
            if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
                $permitidos = ['image/jpeg', 'image/png', 'image/gif'];
                $tipo = $_FILES['imagen']['type'];
                
                if (in_array($tipo, $permitidos)) {
                    $ext = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
                    $imagen = time() . '_' . uniqid() . '.' . $ext;
                    move_uploaded_file($_FILES['imagen']['tmp_name'], '../uploads/' . $imagen);
                }
            }
            
            // Insertar usuario
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO usuarios (nombre, email, password, rol, imagen) 
                    VALUES ('$nombre', '$email', '$password_hash', 'cliente', '$imagen')";
            
            if (mysqli_query($conexion, $sql)) {
                $success = "¡Registro exitoso! Ahora puedes iniciar sesión.";
            } else {
                $error = "Error al registrarse: " . mysqli_error($conexion);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Zay Shop</title>
    <link rel="stylesheet" href="../vista/css/bootstrap.min.css">
    <link rel="stylesheet" href="../vista/css/templatemo.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body p-5">
                        <h2 class="text-center mb-4">📝 Crear Cuenta</h2>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success">
                                <?php echo $success; ?>
                                <br><a href="login.php" class="alert-link">Ir a Iniciar Sesión</a>
                            </div>
                        <?php else: ?>
                        
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3 text-center">
                                <img id="preview" src="../uploads/default.png" 
                                     class="rounded-circle mb-2" width="100" height="100"
                                     style="object-fit: cover; border: 3px solid #59ab6e;">
                                <br>
                                <label class="btn btn-sm btn-outline-success">
                                    📷 Subir Foto
                                    <input type="file" name="imagen" accept="image/*" 
                                           onchange="previewImage(event)" hidden>
                                </label>
                            </div>
                            
                            <div class="mb-3">
                                <label>Nombre Completo</label>
                                <input type="text" name="nombre" class="form-control" 
                                       placeholder="Tu nombre" required>
                            </div>
                            
                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" 
                                       placeholder="correo@ejemplo.com" required>
                            </div>
                            
                            <div class="mb-3">
                                <label>Contraseña</label>
                                <input type="password" name="password" class="form-control" 
                                       placeholder="Mínimo 6 caracteres" required>
                            </div>
                            
                            <div class="mb-4">
                                <label>Confirmar Contraseña</label>
                                <input type="password" name="password_confirm" class="form-control" 
                                       placeholder="Repite tu contraseña" required>
                            </div>
                            
                            <button type="submit" class="btn btn-success w-100 btn-lg">
                                Crear Cuenta
                            </button>
                        </form>
                        <?php endif; ?>
                        
                        <p class="text-center mt-3">
                            ¿Ya tienes cuenta? <a href="login.php">Inicia Sesión</a>
                        </p>
                        <p class="text-center">
                            <a href="../index.php">← Volver a la tienda</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function() {
            var preview = document.getElementById('preview');
            preview.src = reader.result;
        }
        reader.readAsDataURL(event.target.files[0]);
    }
    </script>
</body>
</html>