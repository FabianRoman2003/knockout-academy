<?php
require_once "../includes/auth.php";
require_once "../includes/database.php";
require_once "../includes/config.php";

protegerRuta("maestro");

$db = new Database();
$conn = $db->getConnection();

$usuario_id = $_SESSION['user_id'];

/* ============================================================
   OBTENER ID DEL MAESTRO SEGÚN USUARIO
   ============================================================ */
$stmt = $conn->prepare("
    SELECT id 
    FROM maestros 
    WHERE usuario_id = :uid 
    LIMIT 1
");
$stmt->execute(['uid' => $usuario_id]);
$maestro = $stmt->fetch();

if (!$maestro) {
    die("No se encontró información del maestro.");
}

$maestro_id = $maestro['id'];

/* ============================================================
   OBTENER DISCIPLINAS ASIGNADAS AL MAESTRO
   ============================================================ */
$disciplinas = $db->fetchAll("
    SELECT d.id, d.nombre
    FROM disciplinas d
    INNER JOIN maestros m ON m.disciplina_id = d.id
    WHERE m.id = :mid
", ['mid' => $maestro_id]);

/* ============================================================
   FILTROS DE REPORTE
   ============================================================ */
$f_disciplina = $_GET['disciplina'] ?? "";
$f_inicio     = $_GET['inicio'] ?? "";
$f_fin        = $_GET['fin'] ?? "";

/* ============================================================
   CONSULTA PRINCIPAL DEL REPORTE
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
    WHERE d.id IN (
        SELECT disciplina_id FROM maestros WHERE id = :mid
    )
";

$params = ['mid' => $maestro_id];

if ($f_disciplina !== "") {
    $query .= " AND d.id = :d";
    $params['d'] = $f_disciplina;
}

if ($f_inicio !== "") {
    $query .= " AND a.fecha >= :fi";
    $params['fi'] = $f_inicio;
}

if ($f_fin !== "") {
    $query .= " AND a.fecha <= :ff";
    $params['ff'] = $f_fin;
}

$query .= " ORDER BY a.fecha DESC";

$reporte = $db->fetchAll($query, $params);

?>

<?php include "../includes/header.php"; ?>

<link rel="stylesheet" href="../assets/css/admin.css">

<div class="container">
    <h1>📄 Reporte de Asistencias</h1>
    <p style="color:#bbb;">Filtra y exporta tus reportes.</p>

    <!-- ===================== FILTROS ======================= -->
    <form method="GET" style="margin-bottom:20px;">
        <label>Disciplina:</label>
        <select name="disciplina">
            <option value="">-- Todas --</option>
            <?php foreach ($disciplinas as $d): ?>
                <option value="<?= $d['id'] ?>" <?= ($f_disciplina == $d['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($d['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Desde:</label>
        <input type="date" name="inicio" value="<?= $f_inicio ?>">

        <label>Hasta:</label>
        <input type="date" name="fin" value="<?= $f_fin ?>">

        <button class="cta-button">Filtrar</button>
    </form>

    <!-- ===================== EXPORTAR ======================= -->
    <div style="margin-bottom:20px;">
        <a class="cta-button" 
           href="exportar_asistencias_excel.php?disciplina=<?= $f_disciplina ?>&inicio=<?= $f_inicio ?>&fin=<?= $f_fin ?>">
            📘 Exportar a Excel
        </a>

        <a class="cta-button secondary"
           href="exportar_asistencias_pdf.php?disciplina=<?= $f_disciplina ?>&inicio=<?= $f_inicio ?>&fin=<?= $f_fin ?>">
            📄 Exportar a PDF
        </a>
    </div>

    <!-- ===================== TABLA ======================= -->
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
            <tr><td colspan="4">No hay registros.</td></tr>
        <?php else: ?>
            <?php foreach ($reporte as $r): ?>
                <tr>
                    <td><?= $r['fecha'] ?></td>
                    <td><?= htmlspecialchars($r['nombre'] . " " . $r['apellido']) ?></td>
                    <td><?= htmlspecialchars($r['disciplina']) ?></td>
                    <td><?= htmlspecialchars($r['estado']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>

    <a href="dashboard.php" class="volver-panel">← Volver al Panel</a>
</div>

<?php include "../includes/footer.php"; ?>
