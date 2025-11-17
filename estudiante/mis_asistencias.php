<?php
require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/auth.php';

$auth = new Auth();

// Validar rol
if (!$auth->isLoggedIn() || !$auth->hasPermission(ROLE_STUDENT)) {
    redirect('../login.php');
    exit;
}

$user = $auth->getCurrentUser();
$db = new Database();

// =======================================
// Obtener id del estudiante
// =======================================
$est = $db->fetch("
    SELECT id 
    FROM estudiantes 
    WHERE usuario_id = :uid
    LIMIT 1
", ['uid' => $user['id']]);

if (!$est) {
    die("Error: No se encontró información del estudiante.");
}

$estudiante_id = $est['id'];

// =======================================
// Obtener disciplinas del estudiante
// =======================================
$disciplinas = $db->fetchAll("
    SELECT d.id, d.nombre
    FROM estudiante_disciplinas ed
    JOIN disciplinas d ON d.id = ed.disciplina_id
    WHERE ed.estudiante_id = :id AND ed.activo = 1
", ['id' => $estudiante_id]);

// =======================================
// Filtros
// =======================================
$f_disciplina   = $_GET['disciplina']   ?? '';
$f_desde        = $_GET['desde']        ?? '';
$f_hasta        = $_GET['hasta']        ?? '';

// =======================================
// Cargar asistencias
// =======================================
$query = "
    SELECT 
        a.fecha,
        a.hora,
        a.estado,
        a.observaciones,
        d.nombre AS disciplina,
        u.nombre AS maestro_nom,
        u.apellido AS maestro_ape
    FROM asistencias a
    JOIN disciplinas d ON d.id = a.disciplina_id
    JOIN maestros m ON m.id = a.maestro_id
    JOIN usuarios u ON u.id = m.usuario_id
    WHERE a.estudiante_id = :id
";

$params = ['id' => $estudiante_id];

// Filtrar por disciplina
if (!empty($f_disciplina)) {
    $query .= " AND a.disciplina_id = :disciplina";
    $params['disciplina'] = $f_disciplina;
}

// Filtrar por fechas
if (!empty($f_desde)) {
    $query .= " AND a.fecha >= :desde";
    $params['desde'] = $f_desde;
}
if (!empty($f_hasta)) {
    $query .= " AND a.fecha <= :hasta";
    $params['hasta'] = $f_hasta;
}

$query .= " ORDER BY a.fecha DESC, a.hora DESC";

$asistencias = $db->fetchAll($query, $params);

?>

<?php include '../includes/header.php'; ?>
<link rel="stylesheet" href="../assets/css/admin.css">

<style>
    .filtros-box{
        padding:1rem;
        background:#111;
        border:1px solid #333;
        margin-bottom:1.5rem;
        border-radius:8px;
    }
    .estado-presente{ color:#00e676; font-weight:bold; }
    .estado-ausente{ color:#ff1744; font-weight:bold; }
    .estado-justificado{ color:#ffea00; font-weight:bold; }
    table tr:hover{ background:#1c1c1c; }
</style>

<div class="container">

    <h1>✔ Historial de Asistencias</h1>
    <p style="color:#bbb;">Consulta tus asistencias por disciplina y fecha.</p>

    <!-- ===================================== -->
    <!-- FILTROS -->
    <!-- ===================================== -->
    <div class="filtros-box">
        <form method="GET" style="display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;">
            
            <div>
                <label>Disciplina</label>
                <select name="disciplina">
                    <option value="">Todas</option>
                    <?php foreach ($disciplinas as $d): ?>
                        <option value="<?= $d['id'] ?>" 
                            <?= ($f_disciplina == $d['id'] ? 'selected' : '') ?>>
                            <?= htmlspecialchars($d['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label>Desde</label>
                <input type="date" name="desde" value="<?= $f_desde ?>">
            </div>

            <div>
                <label>Hasta</label>
                <input type="date" name="hasta" value="<?= $f_hasta ?>">
            </div>

            <div style="display:flex;align-items:flex-end;">
                <button class="cta-button" style="width:100%;">Filtrar</button>
            </div>

        </form>
    </div>

    <!-- ===================================== -->
    <!-- TABLA ASISTENCIAS -->
    <!-- ===================================== -->
    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Disciplina</th>
                <th>Maestro</th>
                <th>Estado</th>
                <th>Observaciones</th>
            </tr>
        </thead>
        <tbody>

        <?php if (!$asistencias): ?>
            <tr><td colspan="6">No se encontraron registros.</td></tr>

        <?php else: ?>
            <?php foreach ($asistencias as $a): ?>

                <?php
                    // mapa seguro
                    $mapa_estados = [
                        'presente' => 'estado-presente',
                        'ausente' => 'estado-ausente',
                        'justificado' => 'estado-justificado'
                    ];

                    // validar estado
                    $estado = trim($a['estado'] ?? '');
                    $estado_class = $mapa_estados[$estado] ?? 'estado-justificado';
                ?>

                <tr>
                    <td><?= htmlspecialchars($a['fecha']) ?></td>
                    <td><?= htmlspecialchars(substr($a['hora'],0,5)) ?></td>
                    <td><?= htmlspecialchars($a['disciplina']) ?></td>
                    <td><?= htmlspecialchars($a['maestro_nom'] . ' ' . $a['maestro_ape']) ?></td>
                    <td class="<?= $estado_class ?>">
                        <?= ucfirst($a['estado']) ?>
                    </td>
                    <td><?= htmlspecialchars($a['observaciones'] ?: '—') ?></td>
                </tr>

            <?php endforeach; ?>
        <?php endif; ?>

        </tbody>
    </table>

    <a href="dashboard.php" class="volver-panel">← Volver</a>
</div>

<?php include '../includes/footer.php'; ?>
