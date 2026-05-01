<?php
//Admin
session_start();
require_once '../modelo/Database.php';
require_once 'auth.php';

// Verificar que es admin
if (!esAdmin()) {
    header('Location: ../index.php');
    exit;
}

// Crear usuario
if (isset($_POST['crear'])) {
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $email = mysqli_real_escape_string($conexion, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $rol = $_POST['rol'];
    
    $sql = "INSERT INTO usuarios (nombre, email, password, rol) VALUES ('$nombre', '$email', '$password', '$rol')";
    mysqli_query($conexion, $sql);
}

// Eliminar usuario
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $sql = "DELETE FROM usuarios WHERE id = $id AND rol != 'admin'";
    mysqli_query($conexion, $sql);
}

// Obtener todos los usuarios
$sql = "SELECT id, nombre, email, rol, created_at FROM usuarios ORDER BY id DESC";
$usuarios = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Usuarios - Zay Shop</title>
    <link rel="stylesheet" href="../vista/css/bootstrap.min.css">
    <link rel="stylesheet" href="../vista/css/templatemo.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="../index.php">Zay Shop Admin</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="../index.php">Tienda</a>
                <a class="nav-link" href="logout.php">Cerrar Sesión</a>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <h2>👥 Gestión de Usuarios</h2>
        
        <!-- Formulario crear usuario -->
        <div class="card mb-4">
            <div class="card-body">
                <h5>Crear Nuevo Usuario</h5>
                <form method="POST" class="row g-3">
                    <div class="col-md-3">
                        <input type="text" name="nombre" class="form-control" placeholder="Nombre" required>
                    </div>
                    <div class="col-md-3">
                        <input type="email" name="email" class="form-control" placeholder="Email" required>
                    </div>
                    <div class="col-md-2">
                        <input type="password" name="password" class="form-control" placeholder="Contraseña" required>
                    </div>
                    <div class="col-md-2">
                        <select name="rol" class="form-control">
                            <option value="cliente">Cliente</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" name="crear" class="btn btn-success w-100">Crear</button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Tabla de usuarios -->
        <table class="table table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Fecha</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($u = mysqli_fetch_assoc($usuarios)): ?>
                <tr>
                    <td><?php echo $u['id']; ?></td>
                    <td><?php echo $u['nombre']; ?></td>
                    <td><?php echo $u['email']; ?></td>
                    <td><span class="badge bg-<?php echo $u['rol'] == 'admin' ? 'danger' : 'primary'; ?>">
                        <?php echo $u['rol']; ?>
                    </span></td>
                    <td><?php echo $u['created_at']; ?></td>
                    <td>
                        <?php if ($u['rol'] != 'admin'): ?>
                        <a href="?eliminar=<?php echo $u['id']; ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('¿Eliminar usuario?')">Eliminar</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>