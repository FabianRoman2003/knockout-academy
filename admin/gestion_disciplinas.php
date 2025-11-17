<?php
// admin/gestion_disciplinas.php
require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/auth.php';

$auth = new Auth();
if (!$auth->isLoggedIn() || !$auth->hasPermission(ROLE_ADMIN)) {
    redirect('../index.html');
}

$db = new Database();
$success = '';
$error = '';

/* ==========================================================
   PROCESOS: AGREGAR / EDITAR / DESACTIVAR
========================================================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {

        /** ELIMINAR (DESACTIVAR) */
        if (isset($_POST['eliminar_disciplina'])) {
            $db->update('disciplinas', ['activo' => 0], 'id = :id', ['id' => (int)$_POST['disciplina_id']]);
            $success = 'Disciplina desactivada correctamente.';
        }

        /** EDITAR DISCIPLINA */
        if (isset($_POST['editar_disciplina'])) {
            $db->update('disciplinas', [
                'nombre'       => $_POST['nombre'],
                'descripcion'  => $_POST['descripcion'],
                'imagen_url'   => $_POST['imagen_url'],
                'nivel'        => $_POST['nivel'],
                'costo'        => $_POST['costo'],
                'duracion'     => $_POST['duracion'],
            ], 'id = :id', ['id' => (int)$_POST['disciplina_id']]);

            $success = 'Disciplina actualizada correctamente.';
        }

        /** AGREGAR DISCIPLINA */
        if (isset($_POST['agregar_disciplina'])) {
            $db->insert('disciplinas', [
                'nombre'      => $_POST['nombre'],
                'descripcion' => $_POST['descripcion'],
                'imagen_url'  => $_POST['imagen_url'],
                'nivel'       => $_POST['nivel'],
                'costo'       => $_POST['costo'],
                'duracion'    => $_POST['duracion'],
                'activo'      => 1
            ]);
            $success = 'Disciplina agregada correctamente.';
        }

    } catch (Exception $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}

/* ==========================================================
   CONSULTA PRINCIPAL
========================================================== */
$disciplinas = $db->fetchAll("
    SELECT *
    FROM disciplinas
    ORDER BY id DESC
");
?>

<?php include '../includes/header.php'; ?>
<link rel="stylesheet" href="../assets/css/admin.css">

<div class="container">
    <h1>Gestión de Disciplinas</h1>

    <?php if ($success): ?><div class="success-msg"><?= htmlspecialchars($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="error-msg"><?= htmlspecialchars($error) ?></div><?php endif; ?>


    <!-- TABLA DE DISCIPLINAS -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Disciplina</th>
                <th>Nivel</th>
                <th>Costo</th>
                <th>Duración</th>
                <th>Activa</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>

        <?php if (!$disciplinas): ?>
            <tr><td colspan="7">No hay disciplinas registradas.</td></tr>

        <?php else: ?>
            <?php foreach ($disciplinas as $d): ?>
                <tr>
                    <td><?= $d['id'] ?></td>
                    <td><?= htmlspecialchars($d['nombre']) ?></td>
                    <td><?= htmlspecialchars($d['nivel']) ?></td>
                    <td><?= number_format($d['costo'], 2) ?></td>
                    <td><?= htmlspecialchars($d['duracion']) ?></td>
                    <td><?= $d['activo'] ? '✔️' : '❌' ?></td>

                    <td>

                        <!-- BOTÓN EDITAR -->
                        <button class="cta-button"
                            onclick="abrirModalEditar(
                                <?= $d['id'] ?>,
                                '<?= htmlspecialchars($d['nombre'], ENT_QUOTES) ?>',
                                '<?= htmlspecialchars($d['descripcion'], ENT_QUOTES) ?>',
                                '<?= htmlspecialchars($d['imagen_url'], ENT_QUOTES) ?>',
                                '<?= htmlspecialchars($d['nivel'], ENT_QUOTES) ?>',
                                '<?= $d['costo'] ?>',
                                '<?= htmlspecialchars($d['duracion'], ENT_QUOTES) ?>'
                            )">
                            Editar
                        </button>

                        <!-- BOTÓN ELIMINAR -->
                        <?php if ($d['activo']): ?>
                        <form method="POST" style="display:inline" onsubmit="return confirm('¿Desactivar esta disciplina?');">
                            <input type="hidden" name="disciplina_id" value="<?= $d['id'] ?>">
                            <button type="submit" name="eliminar_disciplina" class="cta-button secondary">Eliminar</button>
                        </form>
                        <?php endif; ?>

                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>

        </tbody>
    </table>

    <a href="dashboard.php" class="volver-panel">← Volver al Panel</a>

    <hr style="margin:2rem 0; border-color:#333;">


    <!-- FORMULARIO AGREGAR DISCIPLINA -->
    <h2>Agregar Nueva Disciplina</h2>

    <form method="POST" style="background:#111;padding:1rem;border:1px solid #333;border-radius:8px;">

        <label>Nombre</label>
        <input type="text" name="nombre" required>

        <label>Descripción</label>
        <textarea name="descripcion" rows="3" required></textarea>

        <label>Imagen (URL)</label>
        <input type="url" name="imagen_url">

        <label>Nivel</label>
        <select name="nivel" required>
            <option value="principiante">Principiante</option>
            <option value="intermedio">Intermedio</option>
            <option value="avanzado">Avanzado</option>
        </select>

        <label>Costo (Bs.)</label>
        <input type="number" name="costo" step="0.01" required>

        <label>Duración</label>
        <input type="text" name="duracion" placeholder="1 mes" required>

        <button type="submit" name="agregar_disciplina" class="cta-button" style="margin-top:1rem;">
            Agregar Disciplina
        </button>
    </form>
</div>


<!-- MODAL EDITAR -->
<div id="modalEditar">
    <form method="POST" onsubmit="return guardarEdicion(event)">
        <h3 style="color:#FFD700;">Editar Disciplina</h3>

        <input type="hidden" id="edit_disciplina_id" name="disciplina_id">

        <label>Nombre</label>
        <input type="text" id="edit_nombre" name="nombre" required>

        <label>Descripción</label>
        <textarea id="edit_descripcion" name="descripcion" rows="3" required></textarea>

        <label>Imagen (URL)</label>
        <input type="url" id="edit_imagen" name="imagen_url">

        <label>Nivel</label>
        <select id="edit_nivel" name="nivel">
            <option value="principiante">Principiante</option>
            <option value="intermedio">Intermedio</option>
            <option value="avanzado">Avanzado</option>
        </select>

        <label>Costo</label>
        <input type="number" id="edit_costo" step="0.01" name="costo" required>

        <label>Duración</label>
        <input type="text" id="edit_duracion" name="duracion" required>

        <div style="display:flex;gap:10px;margin-top:1rem;justify-content:flex-end;">
            <button type="button" class="cta-button secondary" onclick="cerrarModal()">Cancelar</button>
            <button type="submit" name="editar_disciplina" class="cta-button">Guardar Cambios</button>
        </div>
    </form>
</div>


<!-- SCRIPT MODAL -->
<script>
function abrirModalEditar(id, nombre, descripcion, imagen, nivel, costo, duracion) {
    document.getElementById("edit_disciplina_id").value = id;
    document.getElementById("edit_nombre").value = nombre;
    document.getElementById("edit_descripcion").value = descripcion;
    document.getElementById("edit_imagen").value = imagen;
    document.getElementById("edit_nivel").value = nivel;
    document.getElementById("edit_costo").value = costo;
    document.getElementById("edit_duracion").value = duracion;
    document.getElementById("modalEditar").style.display = "flex";
}

function cerrarModal() {
    document.getElementById("modalEditar").style.display = "none";
}

function guardarEdicion(e) {
    e.preventDefault();
    e.target.submit();
}
</script>

<?php include '../includes/footer.php'; ?>
