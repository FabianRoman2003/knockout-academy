<?php
require_once "../includes/auth.php";
require_once "../includes/database.php";
require_once "../includes/config.php";

protegerRuta("maestro");

$db = new Database();
$conn = $db->getConnection();

$usuario_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT id FROM maestros WHERE usuario_id = :uid LIMIT 1");
$stmt->execute(['uid' => $usuario_id]);
$maestro = $stmt->fetch();

if (!$maestro) {
    die("No se encontró información del maestro.");
}

$maestro_id = $maestro['id'];

$f_disc = $_GET['disciplina'] ?? "";
$f_ini  = $_GET['inicio'] ?? "";
$f_fin  = $_GET['fin'] ?? "";

/* ============================================================
   CONSULTA DEL REPORTE
   ============================================================ */
$query = "
    SELECT 
        a.fecha,
        a.estado,
        u.nombre,
        u.apellido,
        d.nombre AS disciplina
    FROM asistencias a
    INNER JOIN estudiantes e ON e.id = a.estudiante_id
    INNER JOIN usuarios u ON u.id = e.usuario_id
    INNER JOIN disciplinas d ON d.id = a.disciplina_id
    WHERE d.id IN (SELECT disciplina_id FROM maestros WHERE id = :mid)
";

$params = ['mid' => $maestro_id];

if ($f_disc !== "") { $query .= " AND d.id = :d"; $params['d'] = $f_disc; }
if ($f_ini  !== "") { $query .= " AND a.fecha >= :fi"; $params['fi'] = $f_ini; }
if ($f_fin  !== "") { $query .= " AND a.fecha <= :ff"; $params['ff'] = $f_fin; }

$query .= " ORDER BY a.fecha DESC";

$reporte = $db->fetchAll($query, $params);

?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reporte PDF</title>

<style>
    body {
        font-family: Arial, sans-serif;
        margin: 40px;
        background: white;
        color: black;
    }
    h1 {
        text-align: center;
        margin-bottom: 20px;
    }
    .info {
        font-size: 14px;
        margin-bottom: 20px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    th, td {
        border: 1px solid #444;
        padding: 6px;
        text-align: left;
    }
    th {
        background: #eee;
    }
    .export-msg {
        margin: 10px 0;
        padding: 10px;
        background: #fffae3;
        border: 1px solid #e3ca80;
        font-size: 14px;
    }
    @media print {
        .no-print {
            display: none;
        }
    }
</style>
</head>

<body>

<div class="no-print export-msg">
    👉 Para exportar este reporte a PDF:  
    **Presiona Ctrl+P → Guardar como PDF**
</div>

<h1>Reporte de Asistencias</h1>

<div class="info">
    <strong>Maestro:</strong> <?= htmlspecialchars($_SESSION['user_name']) ?><br>
    <strong>Fecha:</strong> <?= date("Y-m-d H:i") ?><br>
</div>

<table>
    <thead>
    <tr>
        <th>Fecha</th>
        <th>Estudiante</th>
        <th>Disciplina</th>
        <th>Estado</th>
    </tr>
    </thead>

    <tbody>
    <?php if (!$reporte): ?>
        <tr><td colspan="4">No hay datos.</td></tr>
    <?php else: ?>
        <?php foreach ($reporte as $r): ?>
        <tr>
            <td><?= htmlspecialchars($r['fecha']) ?></td>
            <td><?= htmlspecialchars($r['nombre'] . " " . $r['apellido']) ?></td>
            <td><?= htmlspecialchars($r['disciplina']) ?></td>
            <td><?= htmlspecialchars($r['estado']) ?></td>
        </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>

</body>
</html>
