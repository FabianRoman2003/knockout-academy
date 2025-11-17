<?php
require_once "../includes/auth.php";
require_once "../includes/database.php";
require_once "../includes/config.php";

protegerRuta("maestro");

// Conexión
$db = new Database();
$conn = $db->getConnection();

// Usuario logueado
$usuario_id = $_SESSION['user_id'];

// Obtener ID del maestro según el usuario
$stmt = $conn->prepare("
    SELECT id, disciplina_id
    FROM maestros 
    WHERE usuario_id = :uid 
    LIMIT 1
");
$stmt->execute(['uid' => $usuario_id]);
$maestro = $stmt->fetch();

if (!$maestro) {
    echo "Error: no se encontró información del maestro.";
    exit;
}

$maestro_id     = $maestro['id'];
$disciplina_id  = $maestro['disciplina_id'];

/* ============================================================
   CARGAR CLASES (HORARIO)
   ============================================================ */
$stmt = $conn->prepare("
    SELECT 
        h.*, 
        d.nombre AS disciplina
    FROM horarios h
    INNER JOIN disciplinas d ON d.id = h.disciplina_id
    WHERE h.maestro_id = :mid
    ORDER BY FIELD(h.dia_semana,'lunes','martes','miercoles','jueves','viernes','sabado','domingo'),
             h.hora_inicio
");
$stmt->execute(['mid' => $maestro_id]);
$clases = $stmt->fetchAll();

/* ============================================================
   CARGAR ESTUDIANTES ASIGNADOS A SU DISCIPLINA
   ============================================================ */
$stmt = $conn->prepare("
    SELECT 
        e.id AS estudiante_id,
        u.nombre,
        u.apellido,
        u.email
    FROM estudiante_disciplinas ed
    INNER JOIN estudiantes e ON e.id = ed.estudiante_id
    INNER JOIN usuarios u ON u.id = e.usuario_id
    WHERE ed.disciplina_id = :d 
      AND ed.activo = 1
    ORDER BY u.nombre ASC
");
$stmt->execute(['d' => $disciplina_id]);
$estudiantes = $stmt->fetchAll();
?>

<?php include "../includes/header.php"; ?>

<link rel="stylesheet" href="../assets/css/admin.css">

<style>
    .panel {
        width: 80%;
        margin: 50px auto;
        background: #111;
        padding: 25px;
        border-radius: 12px;
        border: 2px solid #7A0000;
        color: #FFD000;
    }
    .box {
        background:#1a1a1a;
        padding:20px;
        margin-bottom:15px;
        border-left:4px solid #7A0000;
        border-radius:8px;
        color:white;
    }
    .box-title {
        font-size:18px;
        color:#FFD000;
        font-weight:bold;
        margin-bottom:8px;
    }
    .btn-maestro {
        display:inline-block;
        margin:6px 0;
        padding:10px 15px;
        background:#7A0000;
        color:white;
        border-radius:6px;
        text-decoration:none;
        font-weight:bold;
    }
    .btn-maestro:hover {
        background:#9c0000;
    }
    .actions-panel {
        display:flex;
        gap:1rem;
        margin-bottom:1.5rem;
    }
    .cta-button {
        padding:10px 18px;
        background:#FFD000;
        border-radius:6px;
        color:black;
        font-weight:bold;
        text-decoration:none;
    }
    .cta-button.secondary {
        background:#333;
        color:#FFD000;
    }
</style>

<div class="panel">

    <h2>Bienvenido, Maestro <?= htmlspecialchars($_SESSION['user_name']) ?></h2>

    <!-- ACCIONES RÁPIDAS -->
    <div class="actions-panel">
        <a href="../perfil.php" class="cta-button">👤 Mi Perfil</a>
        <a href="../logout.php" class="cta-button secondary">Cerrar Sesión</a>
    </div>

    <!-- =============================== -->
    <!-- SECCIÓN: MIS CLASES -->
    <!-- =============================== -->
    <div class="box">
        <div class="box-title">📘 Mis Clases Asignadas</div>

        <?php if(count($clases) > 0): ?>
            <ul>
                <?php foreach($clases as $c): ?>
                    <li style="margin: 8px 0;">
                        <strong><?= htmlspecialchars($c['disciplina']) ?></strong>
                        — <?= ucfirst($c['dia_semana']) ?>
                        — <?= $c['hora_inicio'] ?> a <?= $c['hora_fin'] ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>No tienes clases asignadas.</p>
        <?php endif; ?>
    </div>

    <!-- =============================== -->
    <!-- SECCIÓN: MIS ESTUDIANTES -->
    <!-- =============================== -->
    <div class="box">
        <div class="box-title">🧑‍🎓 Mis Estudiantes Inscritos</div>

        <?php if(count($estudiantes) > 0): ?>
            <ul>
                <?php foreach($estudiantes as $est): ?>
                    <li style="margin: 6px 0;">
                        <strong><?= htmlspecialchars($est['nombre'] . " " . $est['apellido']) ?></strong>
                        — <?= htmlspecialchars($est['email']) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>No hay estudiantes inscritos a tu disciplina.</p>
        <?php endif; ?>
    </div>

    <!-- =============================== -->
    <!-- SECCIÓN: ACCIONES RÁPIDAS -->
    <!-- =============================== -->
    <div class="box">
        <div class="box-title">📊 Acciones Rápidas</div>

        <a href="asistencias.php" class="btn-maestro">📋 Tomar Asistencias</a>
        <a href="reporte_asistencias.php" class="btn-maestro">📄 Reportes de Asistencia</a>
        <a href="horario.php" class="btn-maestro">🗓 Mi Horario</a>
    </div>

</div>

<?php include "../includes/footer.php"; ?>
