<?php
require_once "../includes/auth.php";
require_once "../includes/database.php";
require_once "../includes/config.php";

protegerRuta("maestro");

$db = new Database();
$conn = $db->getConnection();

// Usuario logueado
$usuario_id = $_SESSION['user_id'];

// Buscar maestro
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
   OBTENER HORARIOS DEL MAESTRO
   ============================================================ */

$horarios = $db->fetchAll("
    SELECT h.*, d.nombre AS disciplina,
    (
        SELECT COUNT(*) 
        FROM estudiante_disciplinas ed
        WHERE ed.disciplina_id = h.disciplina_id
          AND ed.activo = 1
    ) AS inscritos
    FROM horarios h
    INNER JOIN disciplinas d ON d.id = h.disciplina_id
    WHERE h.maestro_id = :mid
    ORDER BY FIELD(h.dia_semana,'lunes','martes','miercoles','jueves','viernes','sabado','domingo'),
             h.hora_inicio
", ['mid' => $maestro_id]);
?>

<?php include "../includes/header.php"; ?>

<link rel="stylesheet" href="../assets/css/admin.css">

<style>
    .horario-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 10px;
        margin-top: 20px;
    }

    .dia-box {
        background: #111;
        padding: 15px;
        border-radius: 10px;
        border: 2px solid #7A0000;
        color: #FFD000;
        min-height: 140px;
    }

    .clase-item {
        background: #1a1a1a;
        padding: 8px;
        margin-top: 10px;
        border-left: 4px solid #7A0000;
        border-radius: 6px;
        color: white;
        font-size: 14px;
    }

    .titulo-dia {
        font-weight: bold;
        color: #FFD000;
        font-size: 16px;
        border-bottom: 1px solid #7A0000;
        padding-bottom: 6px;
        margin-bottom: 8px;
        text-transform: capitalize;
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

<div class="container">
    <h1>Mi Horario Semanal</h1>

    <!-- ACCIONES RÁPIDAS -->
    <div class="actions-panel">
        <a href="../perfil.php" class="cta-button">👤 Mi Perfil</a>
        <a href="../logout.php" class="cta-button secondary">Cerrar Sesión</a>
    </div>

    <div class="horario-grid">
        <?php
        $dias = ['lunes','martes','miercoles','jueves','viernes','sabado','domingo'];

        foreach ($dias as $dia):
            echo "<div class='dia-box'>";
            echo "<div class='titulo-dia'>" . ucfirst($dia) . "</div>";

            $tiene_clases = false;

            foreach ($horarios as $h):
                if ($h['dia_semana'] === $dia):
                    $tiene_clases = true;
                    ?>
                    <div class="clase-item">
                        <strong><?= htmlspecialchars($h['disciplina']) ?></strong><br>
                        <?= $h['hora_inicio'] ?> - <?= $h['hora_fin'] ?><br>
                        👥 Estudiantes: <?= $h['inscritos'] ?>
                    </div>
                    <?php
                endif;
            endforeach;

            if (!$tiene_clases):
                echo "<p style='color:#888;font-size:14px;'>Sin clases</p>";
            endif;

            echo "</div>";
        endforeach;
        ?>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
