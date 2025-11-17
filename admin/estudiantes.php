<?php
require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/auth.php';

$auth = new Auth();
if (!$auth->isLoggedIn() || !$auth->hasPermission(ROLE_ADMIN)) {
    redirect('../index.php');
    exit;
}

$db = new Database();
$success = '';
$error   = '';

/* ======================================================
   API INTERNA SOLO PARA AJAX (LISTAR DISCIPLINAS)
   ====================================================== */
if (isset($_GET['listar_disciplinas'])) {

    $id = (int)$_GET['listar_disciplinas'];

    $todas = $db->fetchAll("
        SELECT id, nombre 
        FROM disciplinas 
        WHERE activo = 1 
        ORDER BY nombre ASC
    ");

    $asignadas = $db->fetchAll("
        SELECT disciplina_id 
        FROM estudiante_disciplinas
        WHERE estudiante_id = :id AND activo = 1
    ", ['id' => $id]);

    $asignadas_ids = array_column($asignadas, 'disciplina_id');

    header('Content-Type: application/json');
    echo json_encode([
        'todas'     => $todas,
        'asignadas' => $asignadas_ids
    ]);
    exit;
}

/* ======================================================
   PROCESOS (AGREGAR / EDITAR / ELIMINAR)
   ====================================================== */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {

        /* -------------------------
           AGREGAR ESTUDIANTE
           ------------------------- */
        if (isset($_POST['agregar_estudiante'])) {

            // Crear usuario
            $usuario_id = $db->insert('usuarios', [
                'email'            => $_POST['email'],
                'password'         => password_hash($_POST['password'], PASSWORD_DEFAULT),
                'nombre'           => $_POST['nombre'],
                'apellido'         => $_POST['apellido'],
                'rol'              => 'estudiante',
                'telefono'         => $_POST['telefono'] ?? null,
                'fecha_nacimiento' => $_POST['fecha_nacimiento'] ?? null
            ]);

            // Crear estudiante
            $estudiante_id = $db->insert('estudiantes', [
                'usuario_id'          => $usuario_id,
                'ci'                  => $_POST['ci'] ?? null,
                'experiencia_previa'  => $_POST['experiencia_previa'],
                'tipo_pago'           => $_POST['tipo_pago'],
                'contacto_emergencia' => $_POST['contacto_emergencia'],
                'telefono_emergencia' => $_POST['telefono_emergencia'],
                'fecha_matricula'     => date('Y-m-d'),
                'activo'              => 1
            ]);

            $nombre_est = $_POST['nombre'] . " " . $_POST['apellido'];

            if (!empty($_POST['disciplinas']) && is_array($_POST['disciplinas'])) {

                foreach ($_POST['disciplinas'] as $disciplina_id) {

                    // Validar capacidad
                    $capacidad = $db->fetch("
                        SELECT capacidad FROM disciplinas WHERE id = :id
                    ", ['id' => $disciplina_id]);

                    if ($capacidad) {

                        $inscritos = $db->fetch("
                            SELECT COUNT(*) AS total
                            FROM estudiante_disciplinas
                            WHERE disciplina_id = :id AND activo = 1
                        ", ['id' => $disciplina_id]);

                        if ($inscritos['total'] >= $capacidad['capacidad']) {
                            throw new Exception("La disciplina ID {$disciplina_id} ha alcanzado su capacidad máxima.");
                        }
                    }

                    // Insertar disciplina
                    $db->insert('estudiante_disciplinas', [
                        'estudiante_id' => $estudiante_id,
                        'disciplina_id' => (int)$disciplina_id,
                        'activo'        => 1
                    ]);

                    $disciplinaInfo = $db->fetch("SELECT nombre FROM disciplinas WHERE id = :id", [
                        'id' => $disciplina_id
                    ]);

                    $maestro = $db->fetch("
                        SELECT u.nombre AS nom, u.apellido AS ape, u.id AS usuario_id
                        FROM maestros m
                        JOIN usuarios u ON u.id = m.usuario_id
                        WHERE m.disciplina_id = :d AND m.activo = 1
                        LIMIT 1
                    ", ['d' => $disciplina_id]);

                    $nombre_maestro = $maestro ? $maestro['nom'] . " " . $maestro['ape'] : "Sin maestro";

                    // Notificación estudiante
                    $db->insert("notificaciones", [
                        "usuario_id" => $usuario_id,
                        "mensaje" => "Has sido inscrito en {$disciplinaInfo['nombre']} — Maestro: {$nombre_maestro}"
                    ]);

                    // Notificación maestro
                    if ($maestro) {
                        $db->insert("notificaciones", [
                            "usuario_id" => $maestro['usuario_id'],
                            "mensaje" => "Nuevo alumno inscrito: {$nombre_est} en {$disciplinaInfo['nombre']}"
                        ]);
                    }
                }
            }

            $success = "Estudiante registrado correctamente.";
        }


        /* -------------------------
           EDITAR ESTUDIANTE
           ------------------------- */
        if (isset($_POST['editar_estudiante'])) {

            $estudiante_id = (int)$_POST['estudiante_id'];

            $row = $db->fetch("
                SELECT usuario_id 
                FROM estudiantes 
                WHERE id = :id
            ", ['id' => $estudiante_id]);

            $usuario_id = $row['usuario_id'];

            $db->update('usuarios', [
                'nombre'   => $_POST['nombre'],
                'apellido' => $_POST['apellido'],
                'email'    => $_POST['email']
            ], 'id = :uid', ['uid' => $usuario_id]);

            $db->update('estudiantes', [
                'ci'                  => $_POST['ci'],
                'tipo_pago'           => $_POST['tipo_pago'],
                'experiencia_previa'  => $_POST['experiencia_previa'],
                'contacto_emergencia' => $_POST['contacto_emergencia'],
                'telefono_emergencia' => $_POST['telefono_emergencia']
            ], 'id = :id', ['id' => $estudiante_id]);

            // Disciplinas
            $db->delete('estudiante_disciplinas', 'estudiante_id = :id', ['id' => $estudiante_id]);

            if (!empty($_POST['disciplinas'])) {
                foreach ($_POST['disciplinas'] as $disciplina_id) {

                    $db->insert('estudiante_disciplinas', [
                        'estudiante_id' => $estudiante_id,
                        'disciplina_id' => (int)$disciplina_id,
                        'activo'        => 1
                    ]);
                }
            }

            $success = "Estudiante actualizado correctamente.";
        }


        /* -------------------------
           ELIMINAR
           ------------------------- */
        if (isset($_POST['eliminar_estudiante'])) {

            $estudiante_id = (int)$_POST['estudiante_id'];

            $db->update('estudiantes', ['activo' => 0], 'id = :id', ['id' => $estudiante_id]);
            $db->update('estudiante_disciplinas', ['activo' => 0], 'estudiante_id = :id', ['id' => $estudiante_id]);

            $success = "Estudiante eliminado correctamente.";
        }

    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}

/* ======================================================
   CONSULTA PRINCIPAL
   ====================================================== */

$estudiantes = $db->fetchAll("
    SELECT 
        e.id AS estudiante_id,
        e.ci,
        e.tipo_pago,
        e.experiencia_previa,
        e.contacto_emergencia,
        e.telefono_emergencia,
        u.nombre,
        u.apellido,
        u.email,
        (
            SELECT GROUP_CONCAT(
                CONCAT(
                    d.nombre,
                    ' — Maestro: ',
                    COALESCE(
                        (SELECT CONCAT(u2.nombre,' ',u2.apellido)
                         FROM maestros m
                         JOIN usuarios u2 ON u2.id = m.usuario_id
                         WHERE m.disciplina_id = d.id AND m.activo = 1
                         LIMIT 1),
                        'Sin asignar'
                    )
                ) SEPARATOR ' | '
            )
            FROM estudiante_disciplinas ed
            JOIN disciplinas d ON d.id = ed.disciplina_id
            WHERE ed.estudiante_id = e.id
              AND ed.activo = 1
        ) AS disciplinas_detalle
    FROM estudiantes e
    JOIN usuarios u ON u.id = e.usuario_id
    WHERE e.activo = 1
    ORDER BY e.id DESC
");

$disciplinas = $db->fetchAll("
    SELECT id, nombre 
    FROM disciplinas 
    WHERE activo = 1
    ORDER BY nombre ASC
");
?>

<?php include '../includes/header.php'; ?>
<link rel="stylesheet" href="../assets/css/admin.css">

<div class="container">
    <h1>Gestión de Estudiantes</h1>

    <?php if ($success): ?><div class="success-msg"><?= htmlspecialchars($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="error-msg"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <!-- ======================================================
         FORMULARIO REGISTRO
         ====================================================== -->
    <h2>Registrar Estudiante</h2>

    <form method="POST">
        <div style="display:grid; grid-template-columns:repeat(2,1fr); gap:1rem;">
            <div><label>Nombre</label><input type="text" name="nombre" required></div>
            <div><label>Apellido</label><input type="text" name="apellido" required></div>
            <div><label>Email</label><input type="email" name="email" required></div>
            <div><label>Contraseña</label><input type="password" name="password" required></div>
            <div><label>Teléfono</label><input type="text" name="telefono"></div>
            <div><label>Fecha Nacimiento</label><input type="date" name="fecha_nacimiento"></div>
            <div><label>CI</label><input type="text" name="ci"></div>
        </div>

        <!-- 🔥 CAMBIO QUE ME PEDISTE -->
        <label style="margin-top:1rem;">Tipo de Pago</label>
        <select name="tipo_pago" required>
            <option value="1_sesion">1 sesión</option>
            <option value="1_semana">1 semana</option>
            <option value="1_mes">1 mes</option>
        </select>

        <label style="margin-top:1rem;">Experiencia Previa</label>
        <select name="experiencia_previa" required>
            <option value="no">No</option>
            <option value="si">Sí</option>
        </select>

        <label style="margin-top:1rem;">Disciplinas</label>
        <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:.5rem;">
            <?php foreach ($disciplinas as $d): ?>
                <label class="checkbox-item">
                    <input type="checkbox" name="disciplinas[]" value="<?= $d['id'] ?>">
                    <?= htmlspecialchars($d['nombre']) ?>
                </label>
            <?php endforeach; ?>
        </div>

        <label>Contacto Emergencia</label>
        <input type="text" name="contacto_emergencia">

        <label>Teléfono Emergencia</label>
        <input type="text" name="telefono_emergencia">

        <button type="submit" name="agregar_estudiante" class="cta-button" style="margin-top:1rem;">
            Registrar Estudiante
        </button>
    </form>

    <hr style="margin:2rem 0; border-color:#333;">

    <!-- ======================================================
         LISTA DE ESTUDIANTES
         ====================================================== -->
    <h2>Estudiantes Registrados</h2>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>CI</th>
            <th>Pago</th>
            <th>Exp</th>
            <th>Disciplinas / Maestro</th>
            <th>Contacto Emerg.</th>
            <th>Tel. Emerg.</th>
            <th>Acciones</th>
        </tr>
        </thead>
        <tbody>
        <?php if (!$estudiantes): ?>
            <tr><td colspan="10">No hay estudiantes.</td></tr>
        <?php else: ?>
            <?php foreach ($estudiantes as $e): ?>
                <tr>
                    <td><?= $e['estudiante_id'] ?></td>
                    <td><?= htmlspecialchars($e['nombre'] . ' ' . $e['apellido']) ?></td>
                    <td><?= htmlspecialchars($e['email']) ?></td>
                    <td><?= htmlspecialchars($e['ci']) ?></td>
                    <td><?= htmlspecialchars($e['tipo_pago']) ?></td>
                    <td><?= htmlspecialchars($e['experiencia_previa']) ?></td>
                    <td><?= htmlspecialchars($e['disciplinas_detalle'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($e['contacto_emergencia'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($e['telefono_emergencia'] ?? '—') ?></td>
                    <td>
                        <button class="cta-button"
                                onclick="abrirModalEditar(
                                    <?= (int)$e['estudiante_id'] ?>,
                                    '<?= addslashes($e['nombre']) ?>',
                                    '<?= addslashes($e['apellido']) ?>',
                                    '<?= addslashes($e['email']) ?>',
                                    '<?= addslashes($e['ci']) ?>',
                                    '<?= $e['tipo_pago'] ?>',
                                    '<?= $e['experiencia_previa'] ?>',
                                    '<?= addslashes($e['contacto_emergencia']) ?>',
                                    '<?= addslashes($e['telefono_emergencia']) ?>'
                                )">
                            Editar
                        </button>

                        <form method="POST" style="display:inline"
                              onsubmit="return confirm('¿Eliminar este estudiante?');">
                            <input type="hidden" name="estudiante_id" value="<?= $e['estudiante_id'] ?>">
                            <button type="submit" name="eliminar_estudiante" class="cta-button secondary">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>

    <a href="dashboard.php" class="volver-panel">← Volver al Panel</a>
</div>

<!-- ======================================================
     MODAL EDITAR
     ====================================================== -->
<div id="modalEditar" style="display:none;">
    <form method="POST" class="modal-box">
        <h3 style="color:#FFD700;">Editar Estudiante</h3>

        <input type="hidden" id="edit_estudiante_id" name="estudiante_id">

        <label>Nombre</label>
        <input id="edit_nombre" name="nombre" type="text" required>

        <label>Apellido</label>
        <input id="edit_apellido" name="apellido" type="text" required>

        <label>Email</label>
        <input id="edit_email" name="email" type="email" required>

        <label>CI</label>
        <input id="edit_ci" name="ci" type="text" required>

        <!-- 🔥 CAMBIO REALIZADO AQUÍ TAMBIÉN -->
        <label>Tipo de Pago</label>
        <select id="edit_pago" name="tipo_pago">
            <option value="1_sesion">1 sesión</option>
            <option value="1_semana">1 semana</option>
            <option value="1_mes">1 mes</option>
        </select>

        <label>Experiencia Previa</label>
        <select id="edit_exp" name="experiencia_previa">
            <option value="no">No</option>
            <option value="si">Sí</option>
        </select>

        <label>Contacto Emergencia</label>
        <input id="edit_contacto" name="contacto_emergencia" type="text">

        <label>Teléfono Emergencia</label>
        <input id="edit_tel_contacto" name="telefono_emergencia" type="text">

        <label>Disciplinas</label>
        <div id="disciplinas_container"
             style="display:grid;grid-template-columns:repeat(2,1fr);gap:.5rem;padding:.5rem 0;"></div>

        <div style="display:flex;gap:.5rem;justify-content:flex-end;margin-top:1rem;">
            <button type="button" class="cta-button secondary" onclick="cerrarModal()">Cancelar</button>
            <button type="submit" name="editar_estudiante" class="cta-button">Guardar</button>
        </div>
    </form>
</div>

<script>
function abrirModalEditar(id, nombre, apellido, email, ci, pago, exp, contacto, telEmerg) {
    document.getElementById('edit_estudiante_id').value = id;
    document.getElementById('edit_nombre').value = nombre;
    document.getElementById('edit_apellido').value = apellido;
    document.getElementById('edit_email').value = email;
    document.getElementById('edit_ci').value = ci;
    document.getElementById('edit_pago').value = pago;
    document.getElementById('edit_exp').value = exp;
    document.getElementById('edit_contacto').value = contacto || '';
    document.getElementById('edit_tel_contacto').value = telEmerg || '';

    let cont = document.getElementById('disciplinas_container');
    cont.innerHTML = '';

    fetch('estudiantes.php?listar_disciplinas=' + id)
        .then(res => res.json())
        .then(data => {
            data.todas.forEach(d => {
                const checked = data.asignadas.includes(d.id) ? 'checked' : '';
                cont.innerHTML += `
                    <label class="checkbox-item">
                        <input type="checkbox" name="disciplinas[]" value="${d.id}" ${checked}>
                        ${d.nombre}
                    </label>
                `;
            });
        });

    document.getElementById('modalEditar').style.display = 'flex';
}

function cerrarModal() {
    document.getElementById('modalEditar').style.display = 'none';
}
</script>

<?php include '../includes/footer.php'; ?>
