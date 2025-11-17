<?php
require_once 'includes/config.php';
require_once 'includes/database.php';
require_once 'includes/auth.php';

$auth = new Auth();

// Debe estar logueado cualquier tipo de usuario
if (!$auth->isLoggedIn()) {
    redirect('login.php');
    exit;
}

$db   = new Database();
$user = $auth->getCurrentUser(); // fila de la tabla usuarios

// --------------------------------------------------
// DETERMINAR A DÓNDE VOLVER SEGÚN EL ROL
// --------------------------------------------------
$dashboardUrl = 'index.php'; // fallback por si acaso

if (isset($user['rol'])) {
    switch ($user['rol']) {
        case 'administrador':
            $dashboardUrl = 'admin/dashboard.php';
            break;
        case 'maestro':
            $dashboardUrl = 'maestro/dashboard.php';
            break;
        case 'estudiante':
            $dashboardUrl = 'estudiante/dashboard.php';
            break;
    }
}

// --------------------------------------------------
// MENSAJES (si actualizar_perfil.php redirige con ?success=1 o ?error=...)
// --------------------------------------------------
$success = isset($_GET['success']) ? 'Perfil actualizado correctamente.' : '';
$error   = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : '';
?>

<?php include 'includes/header.php'; ?>
<link rel="stylesheet" href="assets/css/admin.css">

<div class="container">
    <h1>Mi Perfil</h1>

    <?php if ($success): ?>
        <div class="success-msg"><?= $success ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="error-msg"><?= $error ?></div>
    <?php endif; ?>

    <form action="actualizar_perfil.php" method="POST" class="form-perfil">
        <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:1rem;">
            <div>
                <label>Nombre</label>
                <input type="text" name="nombre" required
                       value="<?= htmlspecialchars($user['nombre']) ?>">
            </div>

            <div>
                <label>Apellido</label>
                <input type="text" name="apellido" required
                       value="<?= htmlspecialchars($user['apellido']) ?>">
            </div>

            <div>
                <label>Teléfono</label>
                <input type="text" name="telefono"
                       value="<?= htmlspecialchars($user['telefono'] ?? '') ?>">
            </div>

            <div>
                <label>Fecha de nacimiento</label>
                <input type="date" name="fecha_nacimiento"
                       value="<?= htmlspecialchars($user['fecha_nacimiento'] ?? '') ?>">
            </div>
        </div>

        <hr style="margin:1.5rem 0;border-color:#333;">

        <h3>Cambiar contraseña (opcional)</h3>

        <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:1rem;">
            <div>
                <label>Nueva contraseña</label>
                <input type="password" name="nueva_password" minlength="6">
            </div>
            <div>
                <label>Confirmar nueva contraseña</label>
                <input type="password" name="confirmar_password" minlength="6">
            </div>
        </div>

        <div style="margin-top:1.5rem;display:flex;gap:1rem;justify-content:flex-end;">
            <a href="<?= $dashboardUrl ?>" class="cta-button secondary">
                ← Volver al panel
            </a>
            <button type="submit" class="cta-button">
                Guardar cambios
            </button>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
