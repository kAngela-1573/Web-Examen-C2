<?php

session_start();

if (isset($_GET['confirmar']) && $_GET['confirmar'] == 'si') {
    $_SESSION['carrito'] = [];
}

header('Location: index.php');
exit;
?>