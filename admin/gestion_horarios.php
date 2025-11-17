<?php
require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/auth.php';

$auth = new Auth();

if (!$auth->isLoggedIn() || !$auth->hasPermission(ROLE_ADMIN)) {
    redirect('../index.php');
}

$db = new Database();
$success = '';
$error = '';

/* ============================
   PROCESAR FORMULARIOS
   ============================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        // DESACTIVAR HORARIO
        if (isset($_POST['eliminar_horario'])) {
            $db->update(
                'horarios',
                ['activo' => 0],
                'id = :id',
                ['id' => (int)$_POST['horario_id']]
            );
            $success = 'Horario desactivado correctamente.';
        }

        // EDITAR HORARIO
        if (isset($_POST['editar_horario'])) {

            $disciplina_id = (int)$_POST['disciplina_id'];

            // Maestro debe coincidir con la disciplina
            $maestro_id = $_POST['maestro_id'] !== '' ? (int)$_POST['maestro_id'] : null;

            // Validar que el maestro enseña esa disciplina
            if ($maestro_id !== null) {
                $valida = $db->fetch("
                    SELECT id FROM maestros
                    WHERE id = :maestro_id AND disciplina_id = :disciplina_id AND activo = 1
                ", [
                    'maestro_id' => $maestro_id,
                    'disciplina_id' => $disciplina_id
                ]);

                if (!$valida) {
                    throw new Exception("El maestro seleccionado NO enseña esta disciplina.");
                }
            }

            $db->update(
                'horarios',
                [
                    'disciplina_id' => $disciplina_id,
                    'maestro_id'    => $maestro_id,
                    'dia_semana'    => $_POST['dia_semana'],
                    'hora_inicio'   => $_POST['hora_inicio'],
                    'hora_fin'      => $_POST['hora_fin']
                ],
                'id = :id',
                ['id' => (int)$_POST['horario_id']]
            );

            $success = 'Horario actualizado correctamente.';
        }

        // AGREGAR HORARIO
        if (isset($_POST['agregar_horario'])) {

            $disciplina_id = (int)$_POST['disciplina_id'];

            $maestro_id = $_POST['maestro_id'] !== '' ? (int)$_POST['maestro_id'] : null;

            // Validar que el maestro enseña la disciplina
            if ($maestro_id !== null) {
                $valida = $db->fetch("
                    SELECT id FROM maestros 
                    WHERE id = :maestro AND disciplina_id = :disciplina AND activo = 1
                ", [
                    'maestro' => $maestro_id,
                    'disciplina' => $disciplina_id
                ]);

                if (!$valida) {
                    throw new Exception("El maestro seleccionado no enseña esta disciplina.");
                }
            }

            $db->insert('horarios', [
                'disciplina_id' => $disciplina_id,
                'maestro_id'    => $maestro_id,
                'dia_semana'    => $_POST['dia_semana'],
                'hora_inicio'   => $_POST['hora_inicio'],
                'hora_fin'      => $_POST['hora_fin'],
                'activo'        => 1
            ]);

            $success = 'Horario agregado correctamente.';
        }

    } catch (Exception $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}

/* ============================
   CONSULTAS
   ============================ */

// Horarios actuales
$horarios = $db->fetchAll("
    SELECT 
        h.id,
        h.disciplina_id,
        h.maestro_id,
        h.dia_semana,
        h.hora_inicio,
        h.hora_fin,
        h.activo,
        d.nombre AS disciplina,
        CONCAT(u.nombre, ' ', u.apellido) AS maestro
    FROM horarios h
    JOIN disciplinas d ON d.id = h.disciplina_id
    LEFT JOIN maestros m ON m.id = h.maestro_id
    LEFT JOIN usuarios u ON u.id = m.usuario_id
    ORDER BY h.dia_semana, h.hora_inicio
");

// Disciplinas
$disciplinas = $db->fetchAll("
    SELECT id, nombre 
    FROM disciplinas 
    WHERE activo = 1
    ORDER BY nombre ASC
");

// Todos los maestros
// (aquí NO filtramos, el filtro se hace en el modal y formulario)
$maestros = $db->fetchAll("
    SELECT 
        m.id,
        m.disciplina_id,
        CONCAT(u.nombre, ' ', u.apellido) AS nombre_completo
    FROM maestros m
    JOIN usuarios u ON u.id = m.usuario_id
    WHERE m.activo = 1
    ORDER BY u.nombre ASC
");

?>

<?php include '../includes/header.php'; ?>
<link rel="stylesheet" href="../assets/css/admin.css">

<div class="container">
    <h1>Gestión de Horarios</h1>

    <?php if ($success): ?><div class="success-msg"><?= $success ?></div><?php endif; ?>
    <?php if ($error): ?><div class="error-msg"><?= $error ?></div><?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Disciplina</th>
                <th>Maestro</th>
                <th>Día</th>
                <th>Inicio</th>
                <th>Fin</th>
                <th>Activo</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
        <?php foreach ($horarios as $h): ?>
            <tr>
                <td><?= $h['id'] ?></td>
                <td><?= htmlspecialchars($h['disciplina']) ?></td>
                <td><?= $h['maestro'] ?: 'Sin asignar' ?></td>
                <td><?= ucfirst($h['dia_semana']) ?></td>
                <td><?= substr($h['hora_inicio'], 0, 5) ?></td>
                <td><?= substr($h['hora_fin'], 0, 5) ?></td>
                <td><?= $h['activo'] ? "✔️" : "❌" ?></td>
                <td>
                    <button class="cta-button"
                        onclick="abrirModalEditar(
                            <?= $h['id'] ?>,
                            <?= $h['disciplina_id'] ?>,
                            <?= $h['maestro_id'] ?: 'null' ?>,
                            '<?= $h['dia_semana'] ?>',
                            '<?= substr($h['hora_inicio'],0,5) ?>',
                            '<?= substr($h['hora_fin'],0,5) ?>'
                        )">
                        Editar
                    </button>
                    <?php if ($h['activo']): ?>
                        <form method="POST" style="display:inline">
                            <input type="hidden" name="horario_id" value="<?= $h['id'] ?>">
                            <button class="cta-button secondary" name="eliminar_horario">Eliminar</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <!-- FORM PARA AGREGAR NUEVO HORARIO -->
    <hr><h2>Agregar Horario</h2>

    <form method="POST" style="padding:1rem;border:1px solid #333;">
        <label>Disciplina</label>
        <select name="disciplina_id" id="new_disciplina_select" required onchange="filtrarMaestrosNuevo()">
            <option value="">Seleccionar...</option>
            <?php foreach ($disciplinas as $d): ?>
                <option value="<?= $d['id'] ?>"><?= $d['nombre'] ?></option>
            <?php endforeach; ?>
        </select>

        <label>Maestro</label>
        <select name="maestro_id" id="new_maestro_select">
            <option value="">(Sin asignar)</option>
        </select>

        <label>Día</label>
        <select name="dia_semana">
            <option value="lunes">Lunes</option>
            <option value="martes">Martes</option>
            <option value="miercoles">Miércoles</option>
            <option value="jueves">Jueves</option>
            <option value="viernes">Viernes</option>
            <option value="sabado">Sábado</option>
            <option value="domingo">Domingo</option>
        </select>

        <label>Inicio</label>
        <input type="time" name="hora_inicio">

        <label>Fin</label>
        <input type="time" name="hora_fin">

        <button class="cta-button" name="agregar_horario">Agregar</button>
    </form>
</div>


<!-- MODAL EDITAR HORARIO -->
<div id="modalEditarHorario">
    <form method="POST" class="modal-box">
        <h3>Editar Horario</h3>

        <input type="hidden" id="edit_horario_id" name="horario_id">

        <label>Disciplina</label>
        <select id="edit_disciplina_id" name="disciplina_id" required onchange="filtrarMaestrosEditar()">
            <?php foreach ($disciplinas as $d): ?>
                <option value="<?= $d['id'] ?>"><?= $d['nombre'] ?></option>
            <?php endforeach; ?>
        </select>

        <label>Maestro</label>
        <select id="edit_maestro_id" name="maestro_id">
            <option value="">(Sin asignar)</option>
        </select>

        <label>Día</label>
        <select id="edit_dia_semana" name="dia_semana">
            <option value="lunes">Lunes</option>
            <option value="martes">Martes</option>
            <option value="miercoles">Miércoles</option>
            <option value="jueves">Jueves</option>
            <option value="viernes">Viernes</option>
            <option value="sabado">Sábado</option>
            <option value="domingo">Domingo</option>
        </select>

        <label>Inicio</label>
        <input type="time" id="edit_hora_inicio" name="hora_inicio">

        <label>Fin</label>
        <input type="time" id="edit_hora_fin" name="hora_fin">

        <button class="cta-button" name="editar_horario">Guardar</button>
        <button type="button" class="cta-button secondary" onclick="cerrarModal()">Cancelar</button>
    </form>
</div>


<script>
const maestrosList = <?= json_encode($maestros) ?>;

/* FILTRAR MAESTROS EN NUEVO HORARIO */
function filtrarMaestrosNuevo() {
    const disciplina = document.getElementById('new_disciplina_select').value;
    const selectMaestro = document.getElementById('new_maestro_select');
    
    selectMaestro.innerHTML = '<option value="">(Sin asignar)</option>';

    maestrosList.forEach(m => {
        if (m.disciplina_id == disciplina) {
            selectMaestro.innerHTML += `<option value="${m.id}">${m.nombre_completo}</option>`;
        }
    });
}

/* FILTRAR MAESTROS AL EDITAR */
function filtrarMaestrosEditar() {
    const disciplina = document.getElementById('edit_disciplina_id').value;
    const maestroSelect = document.getElementById('edit_maestro_id');
    const maestroActual = maestroSelect.getAttribute('data-actual');

    maestroSelect.innerHTML = '<option value="">(Sin asignar)</option>';

    maestrosList.forEach(m => {
        if (m.disciplina_id == disciplina) {
            let selected = (m.id == maestroActual) ? 'selected' : '';
            maestroSelect.innerHTML += `<option value="${m.id}" ${selected}>${m.nombre_completo}</option>`;
        }
    });
}

/* ABRIR MODAL */
function abrirModalEditar(id, disciplina, maestro, dia, inicio, fin) {
    document.getElementById('modalEditarHorario').style.display = 'flex';

    document.getElementById('edit_horario_id').value = id;
    document.getElementById('edit_disciplina_id').value = disciplina;

    document.getElementById('edit_maestro_id').setAttribute('data-actual', maestro ?? "");
    filtrarMaestrosEditar();

    document.getElementById('edit_dia_semana').value = dia;
    document.getElementById('edit_hora_inicio').value = inicio;
    document.getElementById('edit_hora_fin').value = fin;
}

function cerrarModal() {
    document.getElementById('modalEditarHorario').style.display = 'none';
}
</script>

<?php include '../includes/footer.php'; ?>
