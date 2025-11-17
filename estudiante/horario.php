<?php
require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/auth.php';

$auth = new Auth();

// Validar rol estudiante
if (!$auth->isLoggedIn() || !$auth->hasPermission(ROLE_STUDENT)) {
    redirect('../login.php');
    exit;
}

$user = $auth->getCurrentUser();
$db = new Database();

/* ======================================================
   OBTENER ID REAL DEL ESTUDIANTE
====================================================== */
$estudiante = $db->fetch("
    SELECT id 
    FROM estudiantes 
    WHERE usuario_id = :uid
", [
    'uid' => $user['id']
]);

if (!$estudiante) {
    die("Error: No se encontró el registro del estudiante.");
}

$estudiante_id = $estudiante['id'];

/* ======================================================
   OBTENER HORARIOS SEGÚN SUS DISCIPLINAS
====================================================== */
$horarios = $db->fetchAll("
    SELECT 
        d.nombre AS disciplina,
        h.dia_semana,
        h.hora_inicio,
        h.hora_fin,
        m.id AS maestro_id,
        u.nombre AS maestro_nombre,
        u.apellido AS maestro_apellido
    FROM estudiante_disciplinas ed
    JOIN disciplinas d ON d.id = ed.disciplina_id
    JOIN horarios h ON h.disciplina_id = d.id
    LEFT JOIN maestros m ON m.id = h.maestro_id
    LEFT JOIN usuarios u ON u.id = m.usuario_id
    WHERE ed.estudiante_id = :id
      AND ed.activo = 1
      AND h.activo = 1
    ORDER BY FIELD(h.dia_semana, 
            'lunes','martes','miercoles','jueves','viernes','sabado','domingo'),
            h.hora_inicio ASC
", [
    'id' => $estudiante_id
]);
?>

<?php include '../includes/header.php'; ?>

<div class="container">
    <h1>🗓 Mi Horario Semanal</h1>
    <p style="color:#bbb;">Aquí puedes ver tus clases organizadas por día.</p>

    <table style="margin-top:2rem;">
        <thead>
            <tr>
                <th>Disciplina</th>
                <th>Día</th>
                <th>Inicio</th>
                <th>Fin</th>
                <th>Maestro</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!$horarios): ?>
                <tr>
                    <td colspan="5">No tienes horarios asignados actualmente.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($horarios as $h): ?>
                    <tr>
                        <td><?= htmlspecialchars($h['disciplina']) ?></td>
                        <td><?= ucfirst($h['dia_semana']) ?></td>
                        <td><?= $h['hora_inicio'] ?></td>
                        <td><?= $h['hora_fin'] ?></td>
                        <td>
                            <?php if ($h['maestro_id']): ?>
                                <?= htmlspecialchars($h['maestro_nombre'] . ' ' . $h['maestro_apellido']) ?>
                            <?php else: ?>
                                <span style="color:#888;">(Sin maestro asignado)</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="dashboard.php" class="volver-panel">← Volver</a>
</div>

<?php include '../includes/footer.php'; ?>
