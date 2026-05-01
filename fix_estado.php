<?php
// fix_estado.php - Ejecutar UNA SOLA VEZ y luego borrar
require_once 'modelo/Database.php';

$sql = "ALTER TABLE productos ADD COLUMN estado TINYINT(1) DEFAULT 1 AFTER stock";

if (mysqli_query($conexion, $sql)) {
    echo "✅ Columna 'estado' agregada correctamente a la tabla productos.";
} else {
    echo "⚠️ " . mysqli_error($conexion);
}

// Actualizar productos existentes a estado = 1 (activo)
$sql2 = "UPDATE productos SET estado = 1";
mysqli_query($conexion, $sql2);
echo "<br>✅ Productos actualizados.";
?>