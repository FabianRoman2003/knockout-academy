<?php
require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/auth.php';

$auth = new Auth();

// Validar estudiante
if (!$auth->isLoggedIn() || !$auth->hasPermission(ROLE_STUDENT)) {
    redirect('../login.php');
    exit;
}

$user = $auth->getCurrentUser();
$db = new Database();

/* ======================================================
   1. Obtener ID REAL del estudiante
   ====================================================== */
$est = $db->fetch("
    SELECT id 
    FROM estudiantes 
    WHERE usuario_id = :uid
    LIMIT 1
", ['uid' => $user['id']]);

$estudiante_id = $est ? (int)$est['id'] : 0;

/* ======================================================
   2. Notificaciones
   ====================================================== */
$notificaciones = $db->fetchAll("
    SELECT id, mensaje, fecha, leido
    FROM notificaciones
    WHERE usuario_id = :uid
    ORDER BY fecha DESC
", ['uid' => $user['id']]);

/* ======================================================
   3. Pagos pendientes
   ====================================================== */
$pendientes = $db->fetch("
    SELECT COUNT(*) AS total 
    FROM pagos 
    WHERE estudiante_id = :id AND estado_pago = 'pendiente'
", ['id' => $estudiante_id])['total'];

/* ======================================================
   4. Clases inscritas del estudiante (todas)
   ====================================================== */
$clases = $db->fetchAll("
    SELECT 
        h.dia_semana,
        h.hora_inicio,
        h.hora_fin,
        d.nombre AS disciplina,
        CONCAT(u.nombre, ' ', u.apellido) AS maestro
    FROM estudiante_disciplinas ed
    INNER JOIN disciplinas d ON d.id = ed.disciplina_id
    INNER JOIN horarios h ON h.disciplina_id = d.id
    INNER JOIN maestros m ON m.id = h.maestro_id
    INNER JOIN usuarios u ON u.id = m.usuario_id
    WHERE ed.estudiante_id = :est AND ed.activo = 1
", ['est' => $estudiante_id]);

$total_clases_semana = count($clases);

/* ======================================================
   5. Próxima clase real
   ====================================================== */

function diaNumero($dia) {
    return [
        'lunes' => 1,
        'martes' => 2,
        'miercoles' => 3,
        'jueves' => 4,
        'viernes' => 5,
        'sabado' => 6,
        'domingo' => 7
    ][$dia] ?? 0;
}

$hoy_num = date("N");
$hora_actual = date("H:i:s");

$proxima_clase = null;
$mejor_distancia = 999999;

foreach ($clases as $c) {

    $dia = diaNumero($c['dia_semana']);

    // Diferencia de días
    $dif = $dia - $hoy_num;
    if ($dif < 0) $dif += 7;

    // Si es hoy pero ya pasó la hora → siguiente semana
    if ($dif === 0 && $c['hora_inicio'] <= $hora_actual) {
        $dif = 7;
    }

    // Distancia total
    $distancia = ($dif * 24 * 60) + (strtotime($c['hora_inicio']) / 60);

    if ($distancia < $mejor_distancia) {
        $mejor_distancia = $distancia;
        $proxima_clase = $c;
    }
}

?>

<?php include '../includes/header.php'; ?>
<link rel="stylesheet" href="../assets/css/admin.css">

<style>
    .actions-panel { display:flex; gap:1rem; margin-bottom:2rem; }
    .cta-button { padding:10px 18px; background:#FFD000; border-radius:6px; color:black; font-weight:bold; text-decoration:none; }
    .cta-button.secondary { background:#333; color:#FFD000; }
    .notif-box { background:#111; padding:1rem; border:1px solid #333; border-radius:8px; margin-bottom:2rem; }
    .notif-item { background:#1c1c1c; border-left:4px solid #FFD000; padding:10px; margin-bottom:10px; border-radius:6px; color:white; }
    .notif-item.unread { border-left-color:#00c853; }
    .notif-date { font-size:12px; color:#bbb; margin-top:4px; }
</style>

<div class="container">

    <h1>Bienvenido, <?= htmlspecialchars($user['nombre']) ?> 👋</h1>
    <p style="color:#bbb;">Aquí encontrarás tu información académica.</p>

    <!-- Acciones -->
    <div class="actions-panel">
        <a href="../perfil.php" class="cta-button">👤 Mi Perfil</a>
        <a href="../logout.php" class="cta-button secondary">Cerrar Sesión</a>
    </div>

    <!-- Notificaciones -->
    <div class="notif-box">
        <h2 style="color:#FFD000;margin-bottom:10px;">🔔 Notificaciones</h2>

        <?php if (!$notificaciones): ?>
            <p style="color:#888;">No tienes notificaciones.</p>
        <?php else: ?>
            <?php foreach ($notificaciones as $n): ?>
                <div class="notif-item <?= $n['leido'] ? '' : 'unread' ?>">
                    <?= htmlspecialchars($n['mensaje']) ?>
                    <div class="notif-date"><?= date("d/m/Y H:i", strtotime($n['fecha'])) ?></div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- ⭐ Próxima clase -->
    <div class="feature-card" style="margin-bottom:2rem;">
        <h3>🟩 Próxima Clase</h3>

        <?php if ($total_clases_semana == 0): ?>
            <p style="color:#ccc;">No estás inscrito en ninguna disciplina.</p>

        <?php elseif ($proxima_clase): ?>
            <p><strong>Disciplina:</strong> <?= $proxima_clase['disciplina'] ?></p>
            <p><strong>Día:</strong> <?= ucfirst($proxima_clase['dia_semana']) ?></p>
            <p><strong>Hora:</strong> <?= $proxima_clase['hora_inicio'] ?> – <?= $proxima_clase['hora_fin'] ?></p>
            <p><strong>Maestro:</strong> <?= $proxima_clase['maestro'] ?></p>

        <?php else: ?>
            <p style="color:#ccc;">Tienes clases esta semana, pero ninguna pendiente para hoy.</p>
        <?php endif; ?>
    </div>

    <!-- ⭐ Clases de la semana -->
    <div class="feature-card" style="margin-bottom:2rem;">
        <h3>📅 Clases esta semana</h3>

        <?php if ($total_clases_semana == 0): ?>
            <p style="color:#aaa;">No tienes clases asignadas.</p>
        <?php else: ?>
            <p><strong>Total:</strong> <?= $total_clases_semana ?> clases</p>
        <?php endif; ?>
    </div>

    <!-- TARJETAS PRINCIPALES -->
    <div class="features-grid" style="margin-top:2rem;">

        <a href="catalogo_disciplinas.php" class="feature-card"><h3>📚 Catálogo</h3></a>

        <a href="mis_disciplinas.php" class="feature-card"><h3>🥋 Mis Disciplinas</h3></a>

        <a href="horario.php" class="feature-card"><h3>🗓 Mi Horario</h3></a>

        <a href="mis_pagos.php" class="feature-card">
            <h3>💰 Estado de Pagos</h3>
            <p>Pendientes: <?= $pendientes ?></p>
        </a>

        <a href="mis_asistencias.php" class="feature-card"><h3>✔ Historial de Asistencias</h3></a>

    </div>

</div>

<?php include '../includes/footer.php'; ?>
