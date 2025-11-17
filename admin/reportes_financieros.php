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

// Fechas por defecto (últimos 30 días)
$fecha_fin = date('Y-m-d');
$fecha_inicio = date('Y-m-d', strtotime('-30 days'));

if (isset($_GET['inicio'])) $fecha_inicio = $_GET['inicio'];
if (isset($_GET['fin']))    $fecha_fin    = $_GET['fin'];

// =====================================================
// 1) PAGOS DETALLADOS
// =====================================================
$pagos = $db->fetchAll("
    SELECT 
        p.*, 
        u.nombre, 
        u.apellido,
        e.ci
    FROM pagos p
    JOIN estudiantes e ON e.id = p.estudiante_id
    JOIN usuarios u ON u.id = e.usuario_id
    WHERE fecha_pago BETWEEN :inicio AND :fin
    ORDER BY fecha_pago DESC
", [
    'inicio' => $fecha_inicio,
    'fin'    => $fecha_fin
]);

// =====================================================
// 2) TOTALES GENERALES
// =====================================================
$totales = $db->fetch("
    SELECT
        SUM(CASE WHEN estado_pago = 'pagado' THEN monto END) AS pagado,
        SUM(CASE WHEN estado_pago = 'pendiente' THEN monto END) AS pendiente,
        COUNT(*) AS total_registros
    FROM pagos
    WHERE fecha_pago BETWEEN :inicio AND :fin
", [
    'inicio' => $fecha_inicio,
    'fin'    => $fecha_fin
]);

// =====================================================
// 3) TOTALES POR PLAN DE PAGO
// =====================================================
$planes = $db->fetchAll("
    SELECT 
        plan_pago,
        SUM(monto) AS total
    FROM pagos
    WHERE fecha_pago BETWEEN :inicio AND :fin
    GROUP BY plan_pago
", [
    'inicio' => $fecha_inicio,
    'fin'    => $fecha_fin
]);
?>

<?php include '../includes/header.php'; ?>
<link rel="stylesheet" href="../assets/css/admin.css">

<div class="container">

    <h1>📊 Reportes Financieros</h1>

    <!-- FILTRO DE FECHAS -->
    <form method="GET" class="form-filtros" style="margin-bottom:2rem;">
        <label>Desde:</label>
        <input type="date" name="inicio" value="<?= $fecha_inicio ?>">

        <label>Hasta:</label>
        <input type="date" name="fin" value="<?= $fecha_fin ?>">

        <button class="cta-button">Filtrar</button>
    </form>

    <!-- RESUMEN FINANCIERO -->
    <div class="features-grid">

        <div class="feature-card">
            <h3>💵 Totales</h3>
            <p><strong>Total Pagado:</strong> Bs <?= $totales['pagado'] ?? 0 ?></p>
            <p><strong>Total Pendiente:</strong> Bs <?= $totales['pendiente'] ?? 0 ?></p>
            <p><strong>Registros:</strong> <?= $totales['total_registros'] ?? 0 ?></p>
        </div>

        <div class="feature-card">
            <h3>📌 Por Plan de Pago</h3>
            <?php if ($planes): ?>
                <ul>
                    <?php foreach ($planes as $p): ?>
                        <li>
                            <strong><?= strtoupper($p['plan_pago']) ?>:</strong>
                            Bs <?= $p['total'] ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>No hay datos.</p>
            <?php endif; ?>
        </div>

        <div class="feature-card">
            <h3>📄 Exportar</h3>

            <a href="exportar_pdf.php?inicio=<?= $fecha_inicio ?>&fin=<?= $fecha_fin ?>" class="cta-button">
                📕 Exportar PDF
            </a>

            <a href="exportar_excel.php?inicio=<?= $fecha_inicio ?>&fin=<?= $fecha_fin ?>" class="cta-button secondary">
                📗 Exportar Excel
            </a>
        </div>

    </div>

    <hr style="margin: 2rem 0; border-color: #333;">

    <!-- LISTADO DETALLADO -->
    <h2>📄 Historial de Pagos</h2>

    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Estudiante</th>
                <th>CI</th>
                <th>Plan</th>
                <th>Método</th>
                <th>Comprobante</th>
                <th>Monto</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>

        <?php if (!$pagos): ?>
            <tr><td colspan="8">No hay pagos en este período.</td></tr>

        <?php else: ?>
            <?php foreach ($pagos as $p): ?>
                <tr>
                    <td><?= $p['fecha_pago'] ?></td>
                    <td><?= $p['nombre'] . ' ' . $p['apellido'] ?></td>
                    <td><?= $p['ci'] ?></td>
                    <td><?= strtoupper($p['plan_pago']) ?></td>
                    <td><?= ucfirst($p['metodo_pago']) ?></td>
                    <td><?= $p['numero_comprobante'] ?></td>
                    <td>Bs <?= $p['monto'] ?></td>
                    <td>
                        <?= $p['estado_pago'] == 'pagado' 
                                ? "<span style='color:#00e676;font-weight:bold'>Pagado</span>" 
                                : "<span style='color:#ff5252;font-weight:bold'>Pendiente</span>" ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>

        </tbody>
    </table>

    <a href="dashboard.php" class="volver-panel">← Volver</a>

</div>

<?php include '../includes/footer.php'; ?>
