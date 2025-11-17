<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

$auth = new Auth();

// Si no está logueado → login
if (!$auth->isLoggedIn()) {
    redirect('login.php');
    exit;
}

$usuario = $auth->getUser();

// Redirigir según rol
switch ($usuario['rol']) {
    case 'administrador':
        redirect('admin/dashboard.php');
        break;

    case 'maestro':
        redirect('maestro/dashboard.php');
        break;

    case 'estudiante':
        redirect('estudiante/dashboard.php');
        break;

    default:
        // rol desconocido
        redirect('login.php');
        break;
}
