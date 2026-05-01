<?php
// install.php - Ejecutar SOLO UNA VEZ para crear la BD
$servidor = "localhost";
$usuario = "Artemis";
$contrasena = "12345678";

$conexion = mysqli_connect($servidor, $usuario, $contrasena);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Crear base de datos
$sql = "CREATE DATABASE IF NOT EXISTS zay_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
mysqli_query($conexion, $sql);
mysqli_select_db($conexion, "zay_shop");

// Tabla usuarios
$sql = "CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'cliente') DEFAULT 'cliente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conexion, $sql);

// Tabla productos (ya tienes los datos)
$sql = "CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(200) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    imagen VARCHAR(255) DEFAULT 'default.jpg',
    talla VARCHAR(50),
    categoria VARCHAR(100),
    stock INT DEFAULT 10,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conexion, $sql);

// Tabla pedidos
$sql = "CREATE TABLE IF NOT EXISTS pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    total DECIMAL(10,2) NOT NULL,
    estado ENUM('pendiente', 'completado', 'cancelado') DEFAULT 'pendiente',
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
)";
mysqli_query($conexion, $sql);

// Tabla detalle_pedidos
$sql = "CREATE TABLE IF NOT EXISTS detalle_pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT,
    producto_id INT,
    cantidad INT NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
    FOREIGN KEY (producto_id) REFERENCES productos(id)
)";
mysqli_query($conexion, $sql);

$sql = "CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    imagen VARCHAR(255) DEFAULT 'default.png',
    rol ENUM('admin', 'cliente') DEFAULT 'cliente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conexion, $sql);

// Insertar admin por defecto
$password = password_hash('admin123', PASSWORD_DEFAULT);
$sql = "INSERT IGNORE INTO usuarios (nombre, email, password, rol) 
        VALUES ('Admin', 'admin@zay.com', '$password', 'admin')";
mysqli_query($conexion, $sql);

// Insertar cliente de prueba
$password2 = password_hash('cliente123', PASSWORD_DEFAULT);
$sql = "INSERT IGNORE INTO usuarios (nombre, email, password, rol) 
        VALUES ('Cliente Demo', 'cliente@demo.com', '$password2', 'cliente')";
mysqli_query($conexion, $sql);

// Insertar productos
$sql = "INSERT IGNORE INTO productos (id, nombre, descripcion, precio, talla, categoria) VALUES
(1, 'Blusa Blanca de Mujer', 'Blusa blanca elegante para ocasiones formales y casuales.', 89.90, 'M/L/X/XL', 'Ropa Mujer'),
(2, 'Vestido Verde Pacay de Mujer', 'Vestido color verde pacay, diseño moderno y fresco.', 149.90, 'M/L/X/XL', 'Ropa Mujer'),
(3, 'Vestido Veraniego Azul de Mujer', 'Vestido azul veraniego, ligero y cómodo.', 129.90, 'M/L/X/XL', 'Ropa Mujer'),
(4, 'Chaleco Plomo Tradicional de Hombre', 'Chaleco plomo tradicional, ideal para looks formales.', 119.90, 'M/L/X/XL', 'Ropa Hombre'),
(5, 'Saco Elegante Negro de Hombre', 'Saco negro elegante, indispensable en tu guardarropa.', 199.90, 'M/L/X/XL', 'Ropa Hombre'),
(6, 'Chal Negro Veraniego de Mujer', 'Chal negro veraniego, accesorio versátil y estiloso.', 79.90, 'Única', 'Ropa Mujer'),
(7, 'Saco Formal Azul de Hombre', 'Saco formal azul, elegancia y estilo garantizados.', 219.90, 'M/L/X/XL', 'Ropa Hombre'),
(8, 'Conjunto Deportivo Rojo Vino de Mujer', 'Conjunto deportivo rojo vino, comodidad y moda.', 159.90, 'M/L/X/XL', 'Ropa Mujer'),
(9, 'Lentes de Sol Oscuros de Mujer', 'Lentes de sol oscuros, protección UV y estilo.', 69.90, 'Única', 'Accesorios')";
mysqli_query($conexion, $sql);

echo "✅ Base de datos creada correctamente<br>";
echo "🔑 Admin: admin@zay.com / admin123<br>";
echo "👤 Cliente: cliente@demo.com / cliente123<br>";
echo "<a href='index.php'>Ir a la tienda</a>";

mysqli_close($conexion);
?>