<?php

session_start();
require_once 'modelo/Database.php';

// Obtener productos de la BD
$sql = "SELECT * FROM productos";
$resultado = mysqli_query($conexion, $sql);
$productos = mysqli_fetch_all($resultado, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>Zay Shop - Productos</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="apple-touch-icon" href="vista/img/apple-icon.png">
    <link rel="shortcut icon" type="image/x-icon" href="vista/img/favicon.ico">
    <link rel="stylesheet" href="vista/css/bootstrap.min.css">
    <link rel="stylesheet" href="vista/css/templatemo.css">
    <link rel="stylesheet" href="vista/css/custom.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap">
    <link rel="stylesheet" href="vista/css/fontawesome.min.css">
</head>
<body>
    <!-- Top Nav -->
    <nav class="navbar navbar-expand-lg bg-dark navbar-light d-none d-lg-block" id="templatemo_nav_top">
        <div class="container text-light">
            <div class="w-100 d-flex justify-content-between">
                <div>
                    <i class="fa fa-envelope mx-2"></i>
                    <a class="navbar-sm-brand text-light text-decoration-none" href="mailto:info@company.com">info@company.com</a>
                    <i class="fa fa-phone mx-2"></i>
                    <a class="navbar-sm-brand text-light text-decoration-none" href="tel:010-020-0340">010-020-0340</a>
                </div>
                <div>
                    <a class="text-light" href="https://fb.com/templatemo" target="_blank"><i class="fab fa-facebook-f fa-sm fa-fw me-2"></i></a>
                    <a class="text-light" href="https://www.instagram.com/" target="_blank"><i class="fab fa-instagram fa-sm fa-fw me-2"></i></a>
                    <a class="text-light" href="https://twitter.com/" target="_blank"><i class="fab fa-twitter fa-sm fa-fw me-2"></i></a>
                    <a class="text-light" href="https://www.linkedin.com/" target="_blank"><i class="fab fa-linkedin fa-sm fa-fw"></i></a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Header con Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light shadow">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand text-success logo h1 align-self-center" href="index.php">Zay</a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#templatemo_main_nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="align-self-center collapse navbar-collapse flex-fill d-lg-flex justify-content-lg-between" id="templatemo_main_nav">
                <div class="flex-fill">
                    <ul class="nav navbar-nav d-flex justify-content-between mx-lg-auto">
                        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                        <li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li>
                        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="navbar align-self-center d-flex">
                    <!-- Carrito -->
                    <a class="nav-icon position-relative text-decoration-none" href="carrito/index.php">
                        <i class="fa fa-fw fa-cart-arrow-down text-dark mr-1"></i>
                        <span class="position-absolute top-0 left-100 translate-middle badge rounded-pill bg-light text-dark">
                            <?php echo isset($_SESSION['carrito']) ? count($_SESSION['carrito']) : '0'; ?>
                        </span>
                    </a>
                    
                    <!-- Usuario -->
                    <?php if (isset($_SESSION['usuario_id'])): ?>
                        <div class="dropdown">
                            <a class="nav-icon dropdown-toggle text-decoration-none" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <img src="uploads/<?php echo $_SESSION['usuario_imagen'] ?? 'default.png'; ?>" 
                                     class="rounded-circle" width="32" height="32" style="object-fit: cover; border: 2px solid #59ab6e;">
                                <span class="ms-1 small text-dark"><?php echo $_SESSION['usuario_nombre']; ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="users/perfil.php">👤 Mi Perfil</a></li>
                                <li><a class="dropdown-item" href="carrito/index.php">🛒 Mi Carrito</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="users/logout.php">🚪 Cerrar Sesión</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a class="nav-icon position-relative text-decoration-none" href="users/login.php">
                            <i class="fa fa-fw fa-user text-dark mr-3"></i>
                            <span class="position-absolute top-0 left-100 translate-middle badge rounded-pill bg-light text-dark">+</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenido de la tienda -->
    <div class="container py-5">
        <div class="row">
            <!-- Sidebar categorías -->
            <div class="col-lg-3">
                <h1 class="h2 pb-4">Categorías</h1>
                <ul class="list-unstyled templatemo-accordion">
                    <li class="pb-3">
                        <a class="collapsed d-flex justify-content-between h3 text-decoration-none" href="#">Ropa Mujer</a>
                    </li>
                    <li class="pb-3">
                        <a class="collapsed d-flex justify-content-between h3 text-decoration-none" href="#">Ropa Hombre</a>
                    </li>
                    <li class="pb-3">
                        <a class="collapsed d-flex justify-content-between h3 text-decoration-none" href="#">Accesorios</a>
                    </li>
                </ul>
            </div>

            <!-- Productos desde BD -->
            <div class="col-lg-9">
                <div class="row">
                    <?php 
                    $contador = 0;
                    $imagenes_shop = ['shop_01.jpg', 'shop_02.jpg', 'shop_03.jpg', 'shop_04.jpg', 
                                    'shop_05.jpg', 'shop_06.jpg', 'shop_07.jpg', 'shop_08.jpg', 'shop_09.jpg'];
                    
                    foreach ($productos as $producto): 
                        // Usar imagen de la BD o imagen por defecto según orden
                        $imagen = !empty($producto['imagen']) && $producto['imagen'] != 'default.jpg' 
                                ? $producto['imagen'] 
                                : $imagenes_shop[$contador % 9];
                        $contador++;
                    ?>
                    <div class="col-md-4 mb-4">
                        <div class="card product-wap rounded-0 h-100">
                            <div class="card rounded-0">
                                <img class="card-img rounded-0 img-fluid" 
                                    src="vista/img/<?php echo $imagen; ?>" 
                                    alt="<?php echo $producto['nombre']; ?>">
                                <div class="card-img-overlay rounded-0 product-overlay d-flex align-items-center justify-content-center">
                                    <ul class="list-unstyled">
                                        <li><a class="btn btn-success text-white" href="shop-single.php?id=<?php echo $producto['id']; ?>">
                                            <i class="far fa-eye"></i></a></li>
                                        <li><a class="btn btn-success text-white mt-2" href="carrito/agregar.php?id=<?php echo $producto['id']; ?>">
                                            <i class="fas fa-cart-plus"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="card-body text-center">
                                <a href="shop-single.php?id=<?php echo $producto['id']; ?>" class="h3 text-decoration-none">
                                    <?php echo $producto['nombre']; ?>
                                </a>
                                <p class="text-muted small"><?php echo $producto['categoria']; ?></p>
                                <p class="text-muted small">Talla: <?php echo $producto['talla']; ?></p>
                                <p class="h4 text-success">S/ <?php echo number_format($producto['precio'], 2); ?></p>
                                <a href="carrito/agregar.php?id=<?php echo $producto['id']; ?>" 
                                class="btn btn-success w-100 mt-2">
                                    🛒 Agregar al Carrito
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark" id="tempaltemo_footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 pt-5">
                    <h2 class="h2 text-success border-bottom pb-3 border-light logo">Zay Shop</h2>
                    <ul class="list-unstyled text-light footer-link-list">
                        <li><i class="fas fa-map-marker-alt fa-fw"></i> 123 Consectetur at ligula 10660</li>
                        <li><i class="fa fa-phone fa-fw"></i> <a class="text-decoration-none" href="tel:010-020-0340">010-020-0340</a></li>
                        <li><i class="fa fa-envelope fa-fw"></i> <a class="text-decoration-none" href="mailto:info@company.com">info@company.com</a></li>
                    </ul>
                </div>
                <div class="col-md-4 pt-5">
                    <h2 class="h2 text-light border-bottom pb-3 border-light">Productos</h2>
                    <ul class="list-unstyled text-light footer-link-list">
                        <li><a class="text-decoration-none" href="#">Ropa Mujer</a></li>
                        <li><a class="text-decoration-none" href="#">Ropa Hombre</a></li>
                        <li><a class="text-decoration-none" href="#">Accesorios</a></li>
                    </ul>
                </div>
                <div class="col-md-4 pt-5">
                    <h2 class="h2 text-light border-bottom pb-3 border-light">Info</h2>
                    <ul class="list-unstyled text-light footer-link-list">
                        <li><a class="text-decoration-none" href="index.php">Home</a></li>
                        <li><a class="text-decoration-none" href="about.php">About</a></li>
                        <li><a class="text-decoration-none" href="contact.php">Contact</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="w-100 bg-black py-3">
            <div class="container">
                <p class="text-center text-light mb-0">Copyright &copy; 2024 Zay Shop | Designed by TemplateMo</p>
            </div>
        </div>
    </footer>

    <script src="vista/js/jquery-1.11.0.min.js"></script>
    <script src="vista/js/jquery-migrate-1.2.1.min.js"></script>
    <script src="vista/js/bootstrap.bundle.min.js"></script>
    <script src="vista/js/templatemo.js"></script>
</body>
</html>