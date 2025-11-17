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

// Rango de fechas (GET)
$fecha_inicio = $_GET['inicio'] ?? date('Y-m-d', strtotime('-30 days'));
$fecha_fin    = $_GET['fin'] ?? date('Y-m-d');

// Obtener pagos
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

// Encabezado para descargar como PDF impreso desde navegador
header("Content-Type: text/html; charset=UTF-8");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reporte Financiero</title>

<style>
    body {
        font-family: Arial, sans-serif;
        margin: 30px;
        color: #222;
    }
    h1, h2 {
        text-align: center;
        color: #111;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 25px;
    }
    table, th, td {
        border: 1px solid #333;
    }
    th {
        background: #222;
        color: white;
        padding: 8px;
        font-size: 14px;
    }
    td {
        padding: 6px;
        font-size: 13px;
    }
    .sub {
        text-align:center;
        margin-top:5px;
        margin-bottom:20px;
        color:#555;
        font-size:14px;
    }
</style>

</head>
<body>

<h1>Knockout Academy</h1>
<h2>Reporte Financiero</h2>

<div class="sub">
    Periodo: <strong><?= $fecha_inicio ?></strong> hasta <strong><?= $fecha_fin ?></strong>
</div>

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
        <tr><td colspan="8" style="text-align:center;">No hay datos en este periodo.</td></tr>
        <?php else: ?>
            <?php foreach ($pagos as $p): ?>
            <tr>
                <td><?= $p['fecha_pago'] ?></td>
                <td><?= htmlspecialchars($p['nombre']." ".$p['apellido']) ?></td>
                <td><?= $p['ci'] ?></td>
                <td><?= strtoupper($p['plan_pago']) ?></td>
                <td><?= ucfirst($p['metodo_pago']) ?></td>
                <td><?= htmlspecialchars($p['numero_comprobante']) ?></td>
                <td>Bs <?= $p['monto'] ?></td>
                <td><?= ucfirst($p['estado_pago']) ?></td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<script>
// Cuando se abra, automáticamente abrir opción de imprimir PDF
window.onload = function() {
    window.print();
}
</script>

</body>
</html>
