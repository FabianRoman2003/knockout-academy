<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

if (!$auth->isLoggedIn() || !$auth->hasPermission(ROLE_ADMIN)) {
    redirect('../index.html');
}

$db = new Database();

// Cambiar rol de usuario
if (isset($_POST['cambiar_rol'])) {
    $db->update('usuarios', 
        ['rol' => $_POST['nuevo_rol']], 
        'id = :id', 
        ['id' => $_POST['usuario_id']]
    );
    $success = "Rol actualizado correctamente";
}

// Obtener todos los usuarios
$usuarios = $db->fetchAll("SELECT * FROM usuarios ORDER BY fecha_registro DESC");
?>

<?php include '../includes/header.php'; ?>

<div class="container">
    <h1>Gestión de Usuarios</h1>

    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Fecha Registro</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $usuario): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellido']); ?></td>
                        <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                        <td>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="usuario_id" value="<?php echo $usuario['id']; ?>">
                                <select name="nuevo_rol" onchange="this.form.submit()">
                                    <option value="estudiante" <?php echo $usuario['rol'] == 'estudiante' ? 'selected' : ''; ?>>Estudiante</option>
                                    <option value="maestro" <?php echo $usuario['rol'] == 'maestro' ? 'selected' : ''; ?>>Maestro</option>
                                    <option value="administrador" <?php echo $usuario['rol'] == 'administrador' ? 'selected' : ''; ?>>Administrador</option>
                                </select>
                                <input type="hidden" name="cambiar_rol" value="1">
                            </form>
                        </td>
                        <td><?php echo $usuario['fecha_registro']; ?></td>
                        <td>
                            <?php if ($usuario['id'] != $_SESSION['user_id']): ?>
                                <a href="#" class="btn" style="background: #dc3545; padding: 5px 10px; font-size: 0.8rem;">Desactivar</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>