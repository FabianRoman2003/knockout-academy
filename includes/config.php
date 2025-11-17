<?php
// Configuración general y arranque de sesión seguro
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Configuración de base de datos para MySQL Workbench
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'knockout_academy');
define('DB_PORT', '3306');

// Configuración de la aplicación
define('SITE_NAME', 'KNOCK OUT Academy');
define('SITE_URL', 'http://localhost/TecnologiaWebII/proyecto_Academia/');

// Roles del sistema
define('ROLE_STUDENT', 'estudiante');
define('ROLE_TEACHER', 'maestro');
define('ROLE_ADMIN', 'administrador');

// Función para redireccionar
function redirect($url) {
    header("Location: $url");
    exit;
}

// Verificar si el usuario está logueado
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Obtener rol del usuario
function get_user_role() {
    return $_SESSION['user_role'] ?? null;
}

// Verificar permisos
function has_permission($required_role) {
    $user_role = get_user_role();
    $roles = [ROLE_STUDENT => 1, ROLE_TEACHER => 2, ROLE_ADMIN => 3];
    return isset($roles[$user_role]) && $roles[$user_role] >= $roles[$required_role];
}
?>
