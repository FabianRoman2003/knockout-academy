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

if (!$maestro) die("Maestro no encontrado");

$maestro_id = $maestro['id'];

$f_disc = $_GET['disciplina'] ?? "";
$f_ini  = $_GET['inicio'] ?? "";
$f_fin  = $_GET['fin'] ?? "";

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

if ($f_disc !== "") {
    $query .= " AND d.id = :d";
    $params['d'] = $f_disc;
}

if ($f_ini !== "") {
    $query .= " AND a.fecha >= :fi";
    $params['fi'] = $f_ini;
}

if ($f_fin !== "") {
    $query .= " AND a.fecha <= :ff";
    $params['ff'] = $f_fin;
}

$query .= " ORDER BY a.fecha DESC";

$data = $db->fetchAll($query, $params);

/* ========================== HEADER EXCEL ======================= */
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=reporte_asistencias.xls");
header("Pragma: no-cache");
header("Expires: 0");

echo "<table border='1'>";
echo "<tr>
        <th>Fecha</th>
        <th>Estudiante</th>
        <th>Disciplina</th>
        <th>Estado</th>
      </tr>";

foreach ($data as $r) {
    echo "<tr>
            <td>{$r['fecha']}</td>
            <td>{$r['nombre']} {$r['apellido']}</td>
            <td>{$r['disciplina']}</td>
            <td>{$r['estado']}</td>
          </tr>";
}

echo "</table>";
exit;
