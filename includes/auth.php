<?php
require_once 'database.php';

class Auth {
    private $db;

    public function __construct() {
        $this->db = new Database();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Iniciar sesión de usuario
     */
    public function login($email, $password) {
        // Buscar usuario activo por email
        $user = $this->db->fetch(
            "SELECT * FROM usuarios WHERE email = :email AND activo = 1",
            ['email' => $email]
        );

        // Verificar contraseña y existencia
        if ($user && password_verify($password, $user['password'])) {

            // Crear variables de sesión
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role']  = $user['rol'];
            $_SESSION['user_name']  = $user['nombre'] . ' ' . $user['apellido'];
            $_SESSION['login_time'] = time();

            // Actualizar fecha de último acceso
            $this->db->update(
                'usuarios',
                ['ultimo_login' => date('Y-m-d H:i:s')],
                'id = :id',
                ['id' => $user['id']]
            );

            return true;
        }

        return false;
    }

    /**
     * Registrar nuevo usuario
     */
    public function register($user_data) {
        // Verificar si el correo ya está en uso
        $existing = $this->db->fetch(
            "SELECT id FROM usuarios WHERE email = :email",
            ['email' => $user_data['email']]
        );

        if ($existing) {
            return false; // Ya existe el correo
        }

        // Hashear contraseña
        $user_data['password'] = password_hash($user_data['password'], PASSWORD_DEFAULT);

        // Insertar en la BD
        return $this->db->insert('usuarios', $user_data);
    }

    /**
     * Cerrar sesión
     */
    public function logout() {
        session_unset();
        session_destroy();
        session_start();
    }

    /**
     * Verificar si hay sesión activa
     */
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    /**
     * Obtener datos del usuario actual
     */
    public function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }

        return $this->db->fetch(
            "SELECT * FROM usuarios WHERE id = :id",
            ['id' => $_SESSION['user_id']]
        );
    }

    /**
     * Validar permisos según rol
     */
    public function hasPermission($required_role) {
        $user_role = $_SESSION['user_role'] ?? null;
        $roles = [
            'estudiante'     => 1,
            'maestro'        => 2,
            'administrador'  => 3
        ];
        return isset($roles[$user_role]) && $roles[$user_role] >= $roles[$required_role];
    }
}

/* ======================================================
   🔥 FUNCIÓN AGREGADA: protegerRuta()
   Usa tu sistema de roles y tu estructura de sesión.
   NO afecta a tu clase Auth.
====================================================== */

if (!function_exists('protegerRuta')) {
    function protegerRuta($required_role) {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Si no ha iniciado sesión → fuera
        if (!isset($_SESSION['user_role'])) {
            header("Location: ../login.php");
            exit();
        }

        // Rol actual
        $actual = $_SESSION['user_role'];

        // Roles jerarquía
        $roles = [
            'estudiante'     => 1,
            'maestro'        => 2,
            'administrador'  => 3
        ];

        // Si el rol no cumple → fuera
        if (!isset($roles[$actual]) || $roles[$actual] < $roles[$required_role]) {
            header("Location: ../login.php");
            exit();
        }
    }
}
?>
