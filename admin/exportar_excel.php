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

// Fechas recibidas
$fecha_inicio = $_GET['inicio'] ?? date('Y-m-d', strtotime('-30 days'));
$fecha_fin    = $_GET['fin'] ?? date('Y-m-d');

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

// Cabeceras para descargar como Excel
header("Content-Disposition: attachment; filename=reporte_financiero.xls");
header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Pragma: no-cache");
header("Expires: 0");

echo "<table border='1' style='border-collapse:collapse;'>";

// Encabezado bonito
echo "
<tr style='background:#222; color:white; font-weight:bold; text-align:center;'>
    <td colspan='8' style='font-size:18px; padding:10px;'>Knockout Academy - Reporte Financiero</td>
</tr>

<tr style='background:#444; color:white; text-align:center; font-size:14px;'>
    <td colspan='8'>Periodo: $fecha_inicio hasta $fecha_fin</td>
</tr>

<tr></tr>
";

// Cabeceras de columnas
echo "
<tr style='background:#FFD000; font-weight:bold; text-align:center;'>
    <th>Fecha</th>
    <th>Estudiante</th>
    <th>CI</th>
    <th>Plan</th>
    <th>Método</th>
    <th>Comprobante</th>
    <th>Monto (Bs)</th>
    <th>Estado</th>
</tr>
";

if (!$pagos) {
    echo "<tr><td colspan='8' style='text-align:center;'>No hay datos</td></tr>";
} else {
    foreach ($pagos as $p) {

        // Filas con diseño estilo Excel
        echo "
        <tr>
            <td>{$p['fecha_pago']}</td>
            <td>".htmlspecialchars($p['nombre']." ".$p['apellido'])."</td>
            <td>{$p['ci']}</td>
            <td>".strtoupper($p['plan_pago'])."</td>
            <td>".ucfirst($p['metodo_pago'])."</td>
            <td>".htmlspecialchars($p['numero_comprobante'])."</td>
            <td style='background:#e8ffe8;'>Bs {$p['monto']}</td>
            <td>".ucfirst($p['estado_pago'])."</td>
        </tr>
        ";
    }
}

echo "</table>";
exit;
?>
