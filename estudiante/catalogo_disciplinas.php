<?php
require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/auth.php';

// Autenticación
$auth = new Auth();
if (!$auth->isLoggedIn() || !$auth->hasPermission(ROLE_STUDENT)) {
    redirect('../login.php');
    exit;
}

$db = new Database();

// Obtener disciplinas activas
$disciplinas = $db->fetchAll("
    SELECT *
    FROM disciplinas
    WHERE activo = 1
    ORDER BY nombre ASC
");

// Obtener horarios por disciplina (con maestro opcional)
$horarios = $db->fetchAll("
    SELECT 
        h.*,
        m.usuario_id,
        u.nombre AS maestro_nombre,
        u.apellido AS maestro_apellido
    FROM horarios h
    LEFT JOIN maestros m ON m.id = h.maestro_id
    LEFT JOIN usuarios u ON u.id = m.usuario_id
    WHERE h.activo = 1
");
?>

<?php include '../includes/header.php'; ?>

<div class="container">
    <h1>Catálogo de Disciplinas</h1>
    <p style="color:#bbb;">Explora las disciplinas disponibles en la academia.</p>

    <?php if (!$disciplinas): ?>
        <p>No hay disciplinas activas en este momento.</p>
    <?php else: ?>
        <div class="features-grid">
            <?php foreach ($disciplinas as $d): ?>
                <div class="card">
                    <img src="<?= htmlspecialchars($d['imagen_url']) ?>" 
                         alt="<?= htmlspecialchars($d['nombre']) ?>" 
                         class="card-img">

                    <h3><?= htmlspecialchars($d['nombre']) ?></h3>
                    <p><?= htmlspecialchars($d['descripcion']) ?></p>

                    <p><strong>Nivel:</strong> <?= ucfirst($d['nivel']) ?></p>
                    <p><strong>Duración:</strong> <?= htmlspecialchars($d['duracion']) ?></p>
                    <p><strong>Costo:</strong> 
                        <?= $d['costo'] == 0 ? 'Gratis' : $d['costo'] . ' Bs' ?>
                    </p>

                    <h4 style="margin-top:1rem;">Horarios</h4>
                    <?php
                        $hasHorarios = false;
                        foreach ($horarios as $h):
                            if ($h['disciplina_id'] == $d['id']):
                                $hasHorarios = true;
                    ?>
                        <div class="horario-item" style="padding: .4rem; border-bottom: 1px solid #333;">
                            <p><strong><?= ucfirst($h['dia_semana']) ?></strong></p>
                            <p><?= $h['hora_inicio'] ?> - <?= $h['hora_fin'] ?></p>
                            <p>
                                Maestro: 
                                <?= $h['maestro_nombre'] 
                                    ? $h['maestro_nombre'] . ' ' . $h['maestro_apellido'] 
                                    : 'Sin asignar' ?>
                            </p>
                        </div>
                    <?php 
                            endif;
                        endforeach;

                        if (!$hasHorarios) echo "<p>No hay horarios asignados.</p>";
                    ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
.card {
    background:#111;
    padding:1rem;
    border-radius:10px;
    border:1px solid #333;
    color:white;
}
.card-img {
    width:100%;
    height:180px;
    object-fit:cover;
    border-radius:8px;
    margin-bottom:10px;
}
.horario-item p { margin: 0; font-size: .9rem; }
</style>

<?php include '../includes/footer.php'; ?>
