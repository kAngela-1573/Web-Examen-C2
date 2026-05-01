<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function estaLogueado() {
    return isset($_SESSION['usuario_id']);
}

function esAdmin() {
    return isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] == 'admin';
}

function getUsuarioNombre() {
    return $_SESSION['usuario_nombre'] ?? 'Invitado';
}
?>