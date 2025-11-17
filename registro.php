<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
$auth = new Auth();

// Impedir registro si ya inició sesión
if ($auth->isLoggedIn()) {
    redirect('index.php');
}
?>
<?php include 'includes/header.php'; ?>

<main>
    <div class="container">
        <div class="form-container">
            <h2 class="form-title">Registro de Usuario</h2>

            <!-- MENSAJES -->
            <?php if (!empty($_GET['error'])): ?>
                <div class="error-msg"><?= htmlspecialchars($_GET['error']) ?></div>
            <?php endif; ?>

            <?php if (!empty($_GET['success'])): ?>
                <div class="success-msg"><?= htmlspecialchars($_GET['success']) ?></div>
            <?php endif; ?>

            <form method="POST" action="procesar_registro.php">

                <div class="form-group">
                    <label>Nombre:</label>
                    <input type="text" name="nombre" required minlength="2">
                </div>

                <div class="form-group">
                    <label>Apellido:</label>
                    <input type="text" name="apellido" required minlength="2">
                </div>

                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" required>
                </div>

                <div class="form-group">
                    <label>Contraseña:</label>
                    <input type="password" name="password" required minlength="6">
                </div>

                <div class="form-group">
                    <label>Confirmar contraseña:</label>
                    <input type="password" name="confirm_password" required minlength="6">
                </div>

                <button type="submit" class="btn btn-registro">
                    Registrarse
                </button>
            </form>

            <div class="login-link">
                ¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
