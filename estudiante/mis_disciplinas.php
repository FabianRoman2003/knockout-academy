<?php
require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/auth.php';

$auth = new Auth();

// Validar acceso
if (!$auth->isLoggedIn() || !$auth->hasPermission(ROLE_STUDENT)) {
    redirect('../login.php');
    exit;
}

$db = new Database();
$user = $auth->getCurrentUser();

// Obtener ID del estudiante a partir del usuario
$estudiante = $db->fetch(
    "SELECT id FROM estudiantes WHERE usuario_id = :uid",
    ['uid' => $user['id']]
);

if (!$estudiante) {
    die("Error: el estudiante no existe en la tabla estudiantes.");
}

$estudiante_id = $estudiante['id'];

// Obtener disciplinas inscritas
$disciplinas = $db->fetchAll("
    SELECT 
        d.id,
        d.nombre,
        d.descripcion,
        d.imagen_url,
        d.nivel,
        d.costo,
        d.duracion,
        ed.fecha_inscripcion
    FROM estudiante_disciplinas ed
    JOIN disciplinas d ON d.id = ed.disciplina_id
    WHERE ed.estudiante_id = :est AND ed.activo = 1
", ['est' => $estudiante_id]);

// Obtener horarios por disciplina
$horarios_disciplina = [];
foreach ($disciplinas as $disc) {
    $horarios_disciplina[$disc['id']] = $db->fetchAll("
        SELECT 
            h.dia_semana,
            h.hora_inicio,
            h.hora_fin,
            m.id AS maestro_id,
            u.nombre AS maestro_nombre, 
            u.apellido AS maestro_apellido
        FROM horarios h
        LEFT JOIN maestros m ON m.id = h.maestro_id
        LEFT JOIN usuarios u ON u.id = m.usuario_id
        WHERE h.disciplina_id = :did AND h.activo = 1
        ORDER BY FIELD(dia_semana,'lunes','martes','miercoles','jueves','viernes','sabado','domingo')
    ", ['did' => $disc['id']]);
}

?>

<?php include '../includes/header.php'; ?>

<div class="container">
    <h1>🥋 Mis Disciplinas</h1>
    <p style="color:#bbb;">Aquí puedes ver todas las disciplinas en las que estás inscrito.</p>

    <div class="card-grid">
        <?php if (!$disciplinas): ?>
            <p style="color:#ccc;">No estás inscrito en ninguna disciplina aún.</p>
        <?php else: ?>
            <?php foreach ($disciplinas as $disc): ?>
                <div class="card">
                    <img src="<?= htmlspecialchars($disc['imagen_url']) ?>" alt="Disciplina" class="card-img">

                    <h3><?= htmlspecialchars($disc['nombre']) ?></h3>
                    <p style="color:#aaa;"><?= htmlspecialchars($disc['descripcion']) ?></p>

                    <p><strong>Nivel:</strong> <?= $disc['nivel'] ?></p>
                    <p><strong>Duración:</strong> <?= $disc['duracion'] ?></p>
                    <p><strong>Inscrito desde:</strong> <?= date('d/m/Y', strtotime($disc['fecha_inscripcion'])) ?></p>

                    <hr style="border-color:#333;margin:1rem 0;">

                    <h4>🗓 Horarios</h4>
                    <?php if (empty($horarios_disciplina[$disc['id']])): ?>
                        <p style="color:#888;">No hay horarios asignados.</p>
                    <?php else: ?>
                        <ul style="color:#ccc;">
                            <?php foreach ($horarios_disciplina[$disc['id']] as $h): ?>
                                <li>
                                    <strong><?= ucfirst($h['dia_semana']) ?>:</strong>
                                    <?= substr($h['hora_inicio'],0,5) ?> - <?= substr($h['hora_fin'],0,5) ?>
                                    <?php if ($h['maestro_id']): ?>
                                        <br><span style="color:#FFD700;">👨‍🏫 Maestro: 
                                            <?= $h['maestro_nombre'] . " " . $h['maestro_apellido'] ?>
                                        </span>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</div>

<?php include '../includes/footer.php'; ?>
