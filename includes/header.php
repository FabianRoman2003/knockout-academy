<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

$auth = new Auth();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KNOCK OUT Academy</title>
    
    <!-- Enlaces CSS -->
    <link rel="stylesheet" href="/TecnologiaWebII/proyecto_Academia/assets/css/style.css">
    <link rel="stylesheet" href="/TecnologiaWebII/proyecto_Academia/assets/css/header.css">
    <link rel="stylesheet" href="/TecnologiaWebII/proyecto_Academia/assets/css/footer.css">
    <link rel="stylesheet" href="/TecnologiaWebII/proyecto_Academia/assets/css/login.css">
    <link rel="stylesheet" href="/TecnologiaWebII/proyecto_Academia/assets/css/registro.css">
    <link rel="stylesheet" href="/TecnologiaWebII/proyecto_Academia/assets/css/admin.css">
</head>

<body>
    <header class="header">
        <nav class="nav-container">
            <div class="logo">
                <a href="/TecnologiaWebII/proyecto_Academia/index.php" style="text-decoration:none;color:inherit;">
                    KNOCK OUT
                </a>
            </div>

            <ul class="nav-menu">
                <li><a href="/TecnologiaWebII/proyecto_Academia/index.php" class="nav-link">Inicio</a></li>
                <li><a href="/TecnologiaWebII/proyecto_Academia/informacion.php" class="nav-link">Misión y Visión</a></li>
                <li><a href="/TecnologiaWebII/proyecto_Academia/disciplinas.php" class="nav-link">Disciplinas</a></li>
                <li><a href="/TecnologiaWebII/proyecto_Academia/maestros.php" class="nav-link">Maestros</a></li>

                <?php if ($auth->isLoggedIn()): ?>

                    <!-- PANEL ADMIN -->
                    <?php if ($auth->hasPermission(ROLE_ADMIN)): ?>
                        <li><a href="/TecnologiaWebII/proyecto_Academia/admin/dashboard.php" class="nav-link">Panel Admin</a></li>
                    <?php endif; ?>

                    <!-- PANEL MAESTRO -->
                    <?php if ($_SESSION['user_role'] === ROLE_TEACHER): ?>
                        <li><a href="/TecnologiaWebII/proyecto_Academia/maestro/dashboard.php" class="nav-link" style="color:#FFD700;">
                            Panel Maestro
                        </a></li>
                    <?php endif; ?>

                    <!-- PANEL ESTUDIANTE -->
                    <?php if ($_SESSION['user_role'] === ROLE_STUDENT): ?>
                        <li><a href="/TecnologiaWebII/proyecto_Academia/estudiante/dashboard.php" class="nav-link" style="color:#FFD700;">
                            🏠 Mi Panel
                        </a></li>
                    <?php endif; ?>

                    <!-- SALUDO -->
                    <li><span style="color:yellow;">Hola, <?= htmlspecialchars($_SESSION['user_name'] ?? 'Usuario'); ?></span></li>

                    <!-- LOGOUT -->
                    <li><a href="/TecnologiaWebII/proyecto_Academia/logout.php" class="nav-link">Cerrar Sesión</a></li>

                <?php else: ?>

                    <!-- INVITADO -->
                    <li><a href="/TecnologiaWebII/proyecto_Academia/login.php" class="nav-link">Iniciar Sesión</a></li>

                <?php endif; ?>
            </ul>
        </nav>
    </header>
