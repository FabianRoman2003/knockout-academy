<?php
// Iniciar sesión si no está activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Incluir dependencias
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

// Crear instancia de Auth
$auth = new Auth();

// Cerrar sesión correctamente
$auth->logout();

// Redirigir al inicio
header('Location: index.php');
exit;
