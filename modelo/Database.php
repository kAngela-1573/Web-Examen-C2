<?php

    $servidor = "localhost";
    $usuario = "Artemis";
    $contrasena = "12345678";
    $basedatos = "zay_shop";

    $conexion = mysqli_connect($servidor, $usuario, $contrasena, $basedatos);

    if (!$conexion) {
        die("Error de conexión: " . mysqli_connect_error());
    }

    mysqli_set_charset($conexion, "utf8");
?>