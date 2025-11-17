<?php
// Forzar errores visibles durante desarrollo
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Cabecera JSON
header('Content-Type: application/json');

// Incluir archivos base
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/auth.php';

// Asegurar sesión activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$response = ['success' => false, 'message' => '', 'redirect' => ''];

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método no permitido');
    }

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        throw new Exception('Todos los campos son obligatorios');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Correo inválido');
    }

    $auth = new Auth();

    if ($auth->login($email, $password)) {
        $response['success'] = true;
        $response['message'] = 'Inicio de sesión exitoso. Redirigiendo...';

        $rol = $_SESSION['user_role'] ?? 'estudiante';
        switch ($rol) {
            case 'administrador':
                $response['redirect'] = 'admin/dashboard.php';
                break;
            case 'maestro':
                $response['redirect'] = 'maestro/dashboard.php';
                break;
            default:
                $response['redirect'] = 'estudiante/dashboard.php';
        }
    } else {
        throw new Exception('Credenciales incorrectas');
    }

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
exit;
?>
