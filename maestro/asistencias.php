<?php
require_once "../includes/auth.php";
require_once "../includes/database.php";
require_once "../includes/config.php";

protegerRuta("maestro");

$db = new Database();
$conn = $db->getConnection();

// Maestro logueado
$usuario_id = $_SESSION['user_id'];

$maestro = $db->fetch("
    SELECT id 
    FROM maestros 
    WHERE usuario_id = :uid LIMIT 1
", ['uid' => $usuario_id]);

if (!$maestro) {
    die("Error: maestro no encontrado.");
}

$maestro_id = $maestro['id'];

/* ============================================================
   SI EL MAESTRO SELECCIONA UNA CLASE
   ============================================================ */
if (isset($_GET['clase'])) {

    $clase_id = (int)$_GET['clase'];

    // Obtener estudiantes inscritos en esa disciplina
    $estudiantes = $db->fetchAll("
        SELECT e.id, u.nombre, u.apellido
        FROM estudiante_disciplinas ed
        INNER JOIN estudiantes e ON e.id = ed.estudiante_id
        INNER JOIN usuarios u ON u.id = e.usuario_id
        WHERE ed.disciplina_id = (
            SELECT disciplina_id FROM horarios WHERE id = :cid
        )
        AND ed.activo = 1
        ORDER BY u.nombre
    ", ['cid' => $clase_id]);

    ?>
    <?php include "../includes/header.php"; ?>
    <link rel="stylesheet" href="../assets/css/admin.css">

    <style>
        .fecha-box{
            background:#111;
            padding:1rem;
            border:1px solid #333;
            margin-bottom:1rem;
            border-radius:8px;
        }
    </style>

    <div class="container">
        <h2>Tomar Asistencias</h2>

        <!-- ===========================================
             FECHA MANUAL PARA REGISTRAR ASISTENCIA
             =========================================== -->
        <form method="POST" action="guardar_asistencias.php">

            <div class="fecha-box">
                <label><strong>📅 Fecha de asistencia</strong></label>
                <input type="date" name="fecha_asistencia" 
                       required 
                       value="<?= date('Y-m-d') ?>"
                       style="padding:8px;border-radius:6px;border:1px solid #555;background:#222;color:white;">
            </div>

            <input type="hidden" name="clase_id" value="<?= $clase_id ?>">

            <table>
                <thead>
                <tr>
                    <th>Estudiante</th>
                    <th>Estado</th>
                    <th>Obs.</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($estudiantes as $e): ?>
                    <tr>
                        <td><?= htmlspecialchars($e['nombre'] . " " . $e['apellido']) ?></td>
                        <td>
                            <select name="estado[<?= $e['id'] ?>]">
                                <option value="presente">Presente</option>
                                <option value="ausente">Ausente</option>
                                <option value="justificado">Justificado</option>
                            </select>
                        </td>
                        <td>
                            <input type="text" name="observaciones[<?= $e['id'] ?>]" placeholder="Opcional">
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <button class="cta-button" style="margin-top:10px;">Guardar asistencia</button>
        </form>

        <a href="asistencias.php" class="cta-button secondary" style="margin-top:20px;">← Volver</a>
    </div>

    <?php include "../includes/footer.php"; ?>
    <?php
    exit;
}

/* ============================================================
   LISTAR CLASES
   ============================================================ */
$clases = $db->fetchAll("
    SELECT h.*, d.nombre AS disciplina
    FROM horarios h
    INNER JOIN disciplinas d ON d.id = h.disciplina_id
    WHERE h.maestro_id = :mid
    ORDER BY FIELD(h.dia_semana,'lunes','martes','miercoles','jueves','viernes','sabado','domingo'),
             h.hora_inicio
", ['mid' => $maestro_id]);

?>

<?php include "../includes/header.php"; ?>
<link rel="stylesheet" href="../assets/css/admin.css">

<div class="container">
    <h2>Tomar Asistencias</h2>

    <p>Selecciona una clase:</p>

    <ul>
        <?php foreach ($clases as $c): ?>
            <li style="margin-bottom: 10px;">
                <a class="cta-button"
                   href="asistencias.php?clase=<?= $c['id'] ?>">
                    <?= htmlspecialchars($c['disciplina']) ?>
                    — <?= ucfirst($c['dia_semana']) ?>
                    — <?= $c['hora_inicio'] ?> a <?= $c['hora_fin'] ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>

<?php include "../includes/footer.php"; ?>
