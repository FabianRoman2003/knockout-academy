<?php
require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/auth.php';

$auth = new Auth();
if (!$auth->isLoggedIn() || !$auth->hasPermission(ROLE_ADMIN)) {
    redirect('../index.php');
    exit;
}

$db = new Database();
$success = '';
$error = '';

/* ======================================================
   PROCESAR FORMULARIOS
   ====================================================== */

// REGISTRAR NUEVO PAGO
if (isset($_POST['registrar_pago'])) {
    try {
        $db->insert('pagos', [
            'estudiante_id'      => $_POST['estudiante_id'],
            'monto'              => $_POST['monto'],
            'fecha_pago'         => $_POST['fecha_pago'],
            'metodo_pago'        => $_POST['metodo_pago'],
            'numero_comprobante' => $_POST['numero_comprobante'],
            'estado_pago'        => $_POST['estado_pago'],
            'plan_pago'          => $_POST['plan_pago']
        ]);

        $success = "Pago registrado correctamente.";
    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// EDITAR PAGO EXISTENTE
if (isset($_POST['editar_pago'])) {
    try {
        $db->update('pagos', [
            'monto'              => $_POST['monto'],
            'fecha_pago'         => $_POST['fecha_pago'],
            'metodo_pago'        => $_POST['metodo_pago'],
            'numero_comprobante' => $_POST['numero_comprobante'],
            'estado_pago'        => $_POST['estado_pago'],
            'plan_pago'          => $_POST['plan_pago']
        ], 'id = :id', ['id' => $_POST['pago_id']]);

        $success = "Pago actualizado correctamente.";
    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// ELIMINAR PAGO
if (isset($_POST['eliminar_pago'])) {
    try {
        $db->delete('pagos', 'id = :id', ['id' => $_POST['pago_id']]);
        $success = "Pago eliminado.";
    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}

/* ======================================================
   CONSULTAS
   ====================================================== */

$estudiantes = $db->fetchAll("
    SELECT e.id, u.nombre, u.apellido, e.ci
    FROM estudiantes e
    JOIN usuarios u ON u.id = e.usuario_id
    WHERE e.activo = 1
    ORDER BY u.nombre ASC
");

$pagos = $db->fetchAll("
    SELECT 
        p.*,
        u.nombre,
        u.apellido,
        e.ci
    FROM pagos p
    JOIN estudiantes e ON e.id = p.estudiante_id
    JOIN usuarios u ON u.id = e.usuario_id
    ORDER BY p.fecha_pago DESC
");

?>

<?php include '../includes/header.php'; ?>
<link rel="stylesheet" href="../assets/css/admin.css">

<div class="container">

<h1>Gestión de Pagos</h1>

<?php if ($success): ?><div class="success-msg"><?= $success ?></div><?php endif; ?>
<?php if ($error): ?><div class="error-msg"><?= $error ?></div><?php endif; ?>

<!-- ======================================================
     FORMULARIO REGISTRO PAGO
     ====================================================== -->

<h2>Registrar Nuevo Pago</h2>

<form method="POST">

    <label>Estudiante</label>
    <select name="estudiante_id" required>
        <option value="">Selecciona...</option>
        <?php foreach ($estudiantes as $e): ?>
            <option value="<?= $e['id'] ?>">
                <?= $e['nombre'] . ' ' . $e['apellido'] . ' — CI: ' . $e['ci'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Monto</label>
    <input type="number" name="monto" required>

    <label>Fecha Pago</label>
    <input type="date" name="fecha_pago" required>

    <label>Método de Pago</label>
    <select name="metodo_pago">
        <option value="efectivo">Efectivo</option>
        <option value="transferencia">Transferencia</option>
        <option value="tarjeta">Tarjeta</option>
    </select>

    <label>Estado del Pago</label>
    <select name="estado_pago">
        <option value="pagado">Pagado</option>
        <option value="pendiente">Pendiente</option>
    </select>

    <label>Plan de Pago</label>
    <select name="plan_pago" required>
        <option value="1_sesion">1 Sesión</option>
        <option value="1_semana">1 Semana</option>
        <option value="1_mes">1 Mes</option>
    </select>

    <label>Número de Comprobante</label>
    <input type="text" name="numero_comprobante">

    <button type="submit" name="registrar_pago" class="cta-button">Registrar Pago</button>
</form>

<hr>

<!-- ======================================================
     LISTA DE PAGOS
     ====================================================== -->

<h2>Pagos Registrados</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Estudiante</th>
            <th>Monto</th>
            <th>Plan</th>
            <th>Estado</th>
            <th>Fecha</th>
            <th>Método</th>
            <th>Comprobante</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($pagos as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= $p['nombre'] . ' ' . $p['apellido'] ?></td>
                <td>Bs <?= $p['monto'] ?></td>

                <td>
                    <?= match($p['plan_pago']) {
                        '1_sesion' => '1 Sesión',
                        '1_semana' => '1 Semana',
                        '1_mes' => '1 Mes',
                        default => '—'
                    }; ?>
                </td>

                <td><?= $p['estado_pago'] ?></td>
                <td><?= $p['fecha_pago'] ?></td>
                <td><?= $p['metodo_pago'] ?></td>
                <td><?= $p['numero_comprobante'] ?></td>

                <td>
                    <button class="cta-button" onclick="editarPago(
                        <?= $p['id'] ?>,
                        <?= $p['monto'] ?>,
                        '<?= $p['fecha_pago'] ?>',
                        '<?= $p['metodo_pago'] ?>',
                        '<?= $p['numero_comprobante'] ?>',
                        '<?= $p['estado_pago'] ?>',
                        '<?= $p['plan_pago'] ?>'
                    )">Editar</button>

                    <form method="POST" style="display:inline"
                          onsubmit="return confirm('¿Eliminar este pago?');">
                        <input type="hidden" name="pago_id" value="<?= $p['id'] ?>">
                        <button name="eliminar_pago" class="cta-button secondary">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</div>

<!-- ======================================================
     MODAL EDITAR PAGO
     ====================================================== -->

<div id="modalPago" style="display:none;">
    <form method="POST" class="modal-box">

        <h3 style="color:#FFD700;">Editar Pago</h3>

        <input type="hidden" name="pago_id" id="edit_pago_id">

        <label>Monto</label>
        <input type="number" id="edit_monto" name="monto" required>

        <label>Fecha Pago</label>
        <input type="date" id="edit_fecha" name="fecha_pago" required>

        <label>Método Pago</label>
        <select id="edit_metodo" name="metodo_pago">
            <option value="efectivo">Efectivo</option>
            <option value="transferencia">Transferencia</option>
            <option value="tarjeta">Tarjeta</option>
        </select>

        <label>Estado</label>
        <select id="edit_estado" name="estado_pago">
            <option value="pagado">Pagado</option>
            <option value="pendiente">Pendiente</option>
        </select>

        <label>Plan Pago</label>
        <select id="edit_plan" name="plan_pago">
            <option value="1_sesion">1 Sesión</option>
            <option value="1_semana">1 Semana</option>
            <option value="1_mes">1 Mes</option>
        </select>

        <label>Comprobante</label>
        <input type="text" id="edit_comprobante" name="numero_comprobante">

        <div style="display:flex;gap:1rem;margin-top:1rem;">
            <button type="button" class="cta-button secondary" onclick="cerrarModal()">Cancelar</button>
            <button type="submit" name="editar_pago" class="cta-button">Guardar Cambios</button>
        </div>

    </form>
</div>

<script>
function editarPago(id, monto, fecha, metodo, comprobante, estado, plan) {
    document.getElementById('edit_pago_id').value = id;
    document.getElementById('edit_monto').value = monto;
    document.getElementById('edit_fecha').value = fecha;
    document.getElementById('edit_metodo').value = metodo;
    document.getElementById('edit_comprobante').value = comprobante;
    document.getElementById('edit_estado').value = estado;
    document.getElementById('edit_plan').value = plan;

    document.getElementById('modalPago').style.display = 'flex';
}

function cerrarModal() {
    document.getElementById('modalPago').style.display = 'none';
}
</script>

<?php include '../includes/footer.php'; ?>
