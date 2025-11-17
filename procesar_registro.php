<?php
require_once 'includes/config.php';
require_once 'includes/database.php';
require_once 'includes/auth.php';

$db = new Database();
$auth = new Auth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // VALIDACIONES BÁSICAS
    if ($_POST['password'] !== $_POST['confirm_password']) {
        die("Las contraseñas no coinciden.");
    }

    try {
        // Crear usuario
        $usuario_id = $db->insert('usuarios', [
            'email'            => $_POST['email'],
            'password'         => password_hash($_POST['password'], PASSWORD_DEFAULT),
            'nombre'           => $_POST['nombre'],
            'apellido'         => $_POST['apellido'],
            'rol'              => 'estudiante', // Rol por defecto
            'telefono'         => null,
            'fecha_nacimiento' => null,
            'activo'           => 1
        ]);

        // Iniciar sesión automáticamente
        $_SESSION['user_id'] = $usuario_id;

        // Redirigir al dashboard apropiado
        redirect('estudiante/dashboard.php');
        exit;

    } catch (Exception $e) {
        die("Error al registrar usuario: " . $e->getMessage());
    }
}
?>
