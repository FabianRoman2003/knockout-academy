<?php
require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/auth.php';

$auth = new Auth();

if (!$auth->isLoggedIn() || !$auth->hasPermission(ROLE_STUDENT)) {
    redirect('../login.php');
    exit;
}

$user = $auth->getCurrentUser();
$db = new Database();

/* ======================================================
   CONSULTAR PAGOS DEL ESTUDIANTE
   ====================================================== */
$pagos = $db->fetchAll("
    SELECT * 
    FROM pagos 
    WHERE estudiante_id = :id
    ORDER BY fecha_pago DESC
", ['id' => $user['id']]);

$totales = $db->fetch("
    SELECT 
        SUM(CASE WHEN estado_pago = 'pagado' THEN monto END) AS total_pagado,
        SUM(CASE WHEN estado_pago = 'pendiente' THEN monto END) AS total_pendiente
    FROM pagos
    WHERE estudiante_id = :id
", ['id' => $user['id']]);

?>

<?php include '../includes/header.php'; ?>
<link rel="stylesheet" href="../assets/css/admin.css">

<div class="container">

<h1>💰 Estado de Pagos</h1>

<div class="features-grid">

    <div class="feature-card">
        <h3>Total Pagado</h3>
        <p><strong>Bs <?= $totales['total_pagado'] ?? 0 ?></strong></p>
    </div>

    <div class="feature-card">
        <h3>Pendiente</h3>
        <p><strong>Bs <?= $totales['total_pendiente'] ?? 0 ?></strong></p>
    </div>

</div>

<hr>

<h2>Historial Completo</h2>

<table>
    <thead>
        <tr>
            <th>Monto</th>
            <th>Plan</th>
            <th>Estado</th>
            <th>Método</th>
            <th>Comprobante</th>
            <th>Fecha</th>
        </tr>
    </thead>

    <tbody>
        <?php if (!$pagos): ?>
            <tr><td colspan="6">No tienes pagos registrados.</td></tr>
        <?php else: ?>
            <?php foreach ($pagos as $p): ?>
                <tr>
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
                    <td><?= $p['metodo_pago'] ?></td>
                    <td><?= $p['numero_comprobante'] ?></td>
                    <td><?= $p['fecha_pago'] ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<a href="dashboard.php" class="volver-panel">← Volver</a>

</div>

<?php include '../includes/footer.php'; ?>
