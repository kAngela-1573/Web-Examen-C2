<?php
// shop-single.php
session_start();
require_once 'modelo/Database.php';

$id = $_GET['id'] ?? 1;
$sql = "SELECT * FROM productos WHERE id = $id";
$resultado = mysqli_query($conexion, $sql);
$producto = mysqli_fetch_assoc($resultado);

if (!$producto) {
    header('Location: shop.php');
    exit;
}

// Imagen según ID del producto (usando las originales de la plantilla)
$imagenes_single = [
    1 => 'product_single_01.jpg',
    2 => 'product_single_02.jpg',
    3 => 'product_single_03.jpg',
    4 => 'product_single_04.jpg',
    5 => 'product_single_05.jpg',
    6 => 'product_single_06.jpg',
    7 => 'product_single_07.jpg',
    8 => 'product_single_08.jpg',
    9 => 'product_single_09.jpg'
];
$imagen = $imagenes_single[$producto['id']] ?? 'product_single_10.jpg';

// Productos relacionados (misma categoría)
$categoria = mysqli_real_escape_string($conexion, $producto['categoria']);
$sql_relacionados = "SELECT * FROM productos WHERE categoria = '$categoria' AND id != $id LIMIT 4";
$relacionados = mysqli_query($conexion, $sql_relacionados);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>Zay Shop - <?php echo $producto['nombre']; ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="apple-touch-icon" href="vista/img/apple-icon.png">
    <link rel="shortcut icon" type="image/x-icon" href="vista/img/favicon.ico">
    <link rel="stylesheet" href="vista/css/bootstrap.min.css">
    <link rel="stylesheet" href="vista/css/templatemo.css">
    <link rel="stylesheet" href="vista/css/custom.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap">
    <link rel="stylesheet" href="vista/css/fontawesome.min.css">
    <link rel="stylesheet" href="vista/css/slick.min.css">
    <link rel="stylesheet" href="vista/css/slick-theme.css">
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
                    <a class="text-light" href="#"><i class="fab fa-facebook-f fa-sm fa-fw me-2"></i></a>
                    <a class="text-light" href="#"><i class="fab fa-instagram fa-sm fa-fw me-2"></i></a>
                    <a class="text-light" href="#"><i class="fab fa-twitter fa-sm fa-fw me-2"></i></a>
                    <a class="text-light" href="#"><i class="fab fa-linkedin fa-sm fa-fw"></i></a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Header Navbar -->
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
                    <a class="nav-icon position-relative text-decoration-none" href="carrito/index.php">
                        <i class="fa fa-fw fa-cart-arrow-down text-dark mr-1"></i>
                        <span class="position-absolute top-0 left-100 translate-middle badge rounded-pill bg-light text-dark">
                            <?php echo isset($_SESSION['carrito']) ? count($_SESSION['carrito']) : '0'; ?>
                        </span>
                    </a>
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

    <!-- Detalle del Producto -->
    <section class="bg-light py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 mt-5">
                    <div class="card mb-3">
                        <img class="card-img img-fluid" 
                             src="vista/img/<?php echo $imagen; ?>" 
                             alt="<?php echo $producto['nombre']; ?>">
                    </div>
                </div>
                <div class="col-lg-7 mt-5">
                    <div class="card">
                        <div class="card-body">
                            <h1 class="h2"><?php echo $producto['nombre']; ?></h1>
                            <p class="h3 py-2 text-success">S/ <?php echo number_format($producto['precio'], 2); ?></p>
                            <p class="py-2">
                                <i class="fa fa-star text-warning"></i>
                                <i class="fa fa-star text-warning"></i>
                                <i class="fa fa-star text-warning"></i>
                                <i class="fa fa-star text-warning"></i>
                                <i class="fa fa-star text-secondary"></i>
                                <span class="list-inline-item text-dark">Rating 4.8 | 36 Comentarios</span>
                            </p>
                            
                            <h6>Categoría:</h6>
                            <p><span class="badge bg-success"><?php echo $producto['categoria']; ?></span></p>
                            
                            <h6>Descripción:</h6>
                            <p><?php echo $producto['descripcion']; ?></p>
                            
                            <h6>Talla disponible:</h6>
                            <p><?php echo $producto['talla']; ?></p>
                            
                            <h6>Stock:</h6>
                            <p><?php echo $producto['stock']; ?> unidades disponibles</p>
                            
                            <div class="row pt-3">
                                <div class="col d-grid">
                                    <a href="carrito/agregar.php?id=<?php echo $producto['id']; ?>" 
                                       class="btn btn-success btn-lg">
                                        🛒 Agregar al Carrito
                                    </a>
                                </div>
                                <div class="col d-grid">
                                    <a href="shop.php" class="btn btn-outline-secondary btn-lg">
                                        ← Seguir Comprando
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Productos Relacionados -->
    <?php if (mysqli_num_rows($relacionados) > 0): ?>
    <section class="py-5">
        <div class="container">
            <h3 class="text-center mb-4">Productos Relacionados</h3>
            <div class="row">
                <?php 
                $img_rel = ['shop_01.jpg', 'shop_02.jpg', 'shop_03.jpg', 'shop_04.jpg', 
                            'shop_05.jpg', 'shop_06.jpg', 'shop_07.jpg', 'shop_08.jpg', 'shop_09.jpg'];
                $cont = 0;
                while ($rel = mysqli_fetch_assoc($relacionados)): 
                    $imagen_rel = $img_rel[$cont % 9];
                    $cont++;
                ?>
                <div class="col-md-3 mb-3">
                    <div class="card product-wap rounded-0">
                        <div class="card rounded-0">
                            <img class="card-img rounded-0 img-fluid" 
                                 src="vista/img/<?php echo $imagen_rel; ?>" 
                                 alt="<?php echo $rel['nombre']; ?>">
                            <div class="card-img-overlay rounded-0 product-overlay d-flex align-items-center justify-content-center">
                                <ul class="list-unstyled">
                                    <li><a class="btn btn-success text-white" href="shop-single.php?id=<?php echo $rel['id']; ?>">
                                        <i class="far fa-eye"></i></a></li>
                                    <li><a class="btn btn-success text-white mt-2" href="carrito/agregar.php?id=<?php echo $rel['id']; ?>">
                                        <i class="fas fa-cart-plus"></i></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="card-body text-center">
                            <a href="shop-single.php?id=<?php echo $rel['id']; ?>" class="h6 text-decoration-none">
                                <?php echo $rel['nombre']; ?>
                            </a>
                            <p class="text-success fw-bold">S/ <?php echo number_format($rel['precio'], 2); ?></p>
                            <a href="carrito/agregar.php?id=<?php echo $rel['id']; ?>" 
                               class="btn btn-success btn-sm w-100">
                                🛒 Agregar
                            </a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="bg-dark" id="tempaltemo_footer">
        <div class="container py-4">
            <p class="text-center text-light mb-0">Copyright &copy; 2024 Zay Shop | Designed by TemplateMo</p>
        </div>
    </footer>

    <script src="vista/js/jquery-1.11.0.min.js"></script>
    <script src="vista/js/jquery-migrate-1.2.1.min.js"></script>
    <script src="vista/js/bootstrap.bundle.min.js"></script>
    <script src="vista/js/templatemo.js"></script>
    <script src="vista/js/slick.min.js"></script>
</body>
</html>