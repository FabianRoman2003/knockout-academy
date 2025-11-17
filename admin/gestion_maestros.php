<?php
// admin/gestion_maestros.php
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

/* ======================================================
   PROCESOS: ELIMINAR / EDITAR / AGREGAR
   ====================================================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Desactivar maestro
        if (isset($_POST['eliminar_maestro'])) {
            $db->update('maestros', ['activo' => 0], 'id = :id', ['id' => (int)$_POST['maestro_id']]);
            $success = 'Maestro desactivado correctamente.';
        }

        // Editar maestro
        if (isset($_POST['editar_maestro'])) {
            $db->update('maestros', [
                'grado'        => $_POST['grado'] ?? null,
                'club_escuela' => $_POST['club_escuela'] ?? null,
                'experiencia'  => $_POST['experiencia'] ?? null,
                'foto_url'     => $_POST['foto_url'] ?? null,
                'disciplina_id'=> $_POST['disciplina_id'] ?? null
            ], 'id = :id', ['id' => (int)$_POST['maestro_id']]);
            $success = 'Datos del maestro actualizados.';
        }

        // Agregar maestro nuevo
        if (isset($_POST['agregar_maestro'])) {
            $usuario_id = $db->insert('usuarios', [
                'email'            => $_POST['email'],
                'password'         => password_hash($_POST['password'], PASSWORD_DEFAULT),
                'nombre'           => $_POST['nombre'],
                'apellido'         => $_POST['apellido'],
                'rol'              => 'maestro',
                'telefono'         => $_POST['telefono'] ?? null,
                'fecha_nacimiento' => $_POST['fecha_nacimiento'] ?? null
            ]);

            $db->insert('maestros', [
                'usuario_id'        => $usuario_id,
                'fecha_nacimiento'  => $_POST['fecha_nacimiento'] ?? null,
                'grado'             => $_POST['grado'] ?? null,
                'club_escuela'      => $_POST['club_escuela'] ?? null,
                'disciplina_id'     => $_POST['disciplina_id'] ?? null,
                'experiencia'       => $_POST['experiencia'] ?? null,
                'biografia'         => $_POST['biografia'] ?? null,
                'foto_url'          => $_POST['foto_url'] ?? null,
                'fecha_contratacion'=> date('Y-m-d'),
                'activo'            => 1
            ]);
            $success = 'Maestro agregado correctamente.';
        }

    } catch (Exception $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}

/* ======================================================
   CONSULTAS PRINCIPALES
   ====================================================== */
$maestros = $db->fetchAll("
    SELECT 
        m.id              AS maestro_id,
        m.activo,
        m.grado,
        m.club_escuela,
        m.experiencia,
        m.foto_url,
        m.fecha_contratacion,
        u.nombre,
        u.apellido,
        u.email,
        u.telefono,
        d.nombre AS disciplina
    FROM maestros m
    JOIN usuarios u ON u.id = m.usuario_id
    LEFT JOIN disciplinas d ON m.disciplina_id = d.id
    ORDER BY m.id DESC
");

$disciplinas = $db->fetchAll("SELECT id, nombre FROM disciplinas ORDER BY nombre ASC");
?>

<?php include '../includes/header.php'; ?>
<link rel="stylesheet" href="../assets/css/admin.css">

<div class="container">
    <h1>Gestión de Maestros</h1>

    <?php if ($success): ?><div class="success-msg"><?= htmlspecialchars($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="error-msg"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Maestro</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Disciplina</th>
                <th>Grado</th>
                <th>Club/Escuela</th>
                <th>Activo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$maestros): ?>
                <tr><td colspan="9">No hay maestros registrados.</td></tr>
            <?php else: ?>
                <?php foreach ($maestros as $m): ?>
                <tr>
                    <td><?= $m['maestro_id'] ?></td>
                    <td><?= htmlspecialchars($m['nombre'] . ' ' . $m['apellido']) ?></td>
                    <td><?= htmlspecialchars($m['email']) ?></td>
                    <td><?= htmlspecialchars($m['telefono'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($m['disciplina'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($m['grado'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($m['club_escuela'] ?? '—') ?></td>
                    <td><?= $m['activo'] ? '✔️' : '❌' ?></td>
                    <td>
                        <button class="cta-button" onclick="abrirModalEditar(
                            <?= $m['maestro_id'] ?>,
                            '<?= htmlspecialchars($m['grado'] ?? '', ENT_QUOTES) ?>',
                            '<?= htmlspecialchars($m['club_escuela'] ?? '', ENT_QUOTES) ?>',
                            '<?= htmlspecialchars($m['experiencia'] ?? '', ENT_QUOTES) ?>',
                            '<?= htmlspecialchars($m['foto_url'] ?? '', ENT_QUOTES) ?>',
                            '<?= htmlspecialchars($m['disciplina'] ?? '', ENT_QUOTES) ?>'
                        )">Editar</button>
                        <?php if ($m['activo']): ?>
                        <form method="POST" style="display:inline" onsubmit="return confirm('¿Eliminar este maestro? (Se desactivará del sistema)');">
    <input type="hidden" name="maestro_id" value="<?= $m['maestro_id'] ?>">
    <button type="submit" name="eliminar_maestro" class="cta-button secondary">Eliminar</button>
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

    <h2>Agregar Maestro</h2>
    <form method="POST" style="background:#111;padding:1rem;border:1px solid #333;border-radius:8px;">
        <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:1rem;">
            <div><label>Nombre</label><input type="text" name="nombre" required></div>
            <div><label>Apellido</label><input type="text" name="apellido" required></div>
            <div><label>Email</label><input type="email" name="email" required></div>
            <div><label>Contraseña</label><input type="text" name="password" value="password" required></div>
            <div><label>Teléfono</label><input type="text" name="telefono"></div>
            <div><label>Fecha Nacimiento</label><input type="date" name="fecha_nacimiento"></div>
            <div><label>Grado</label><input type="text" name="grado"></div>
            <div><label>Club/Escuela</label><input type="text" name="club_escuela"></div>
        </div>

        <div style="margin-top:1rem;">
            <label>Disciplina</label>
            <select name="disciplina_id" required>
                <option value="">Seleccionar...</option>
                <?php foreach ($disciplinas as $d): ?>
                    <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div style="margin-top:1rem;">
            <label>Experiencia</label>
            <textarea name="experiencia" rows="3"></textarea>
        </div>
        <div style="margin-top:1rem;">
            <label>Foto (URL)</label>
            <input type="url" name="foto_url" placeholder="https://...">
        </div>
        <button type="submit" name="agregar_maestro" class="cta-button" style="margin-top:1rem;">Agregar Maestro</button>
    </form>
</div>

<!-- Modal de edición -->
<div id="modalEditar">
  <form method="POST" onsubmit="return guardarEdicion(event)">
    <h3 style="color:#FFD700;">Editar Maestro</h3>
    <input type="hidden" id="edit_maestro_id" name="maestro_id">
    <label>Grado</label><input id="edit_grado" name="grado" type="text">
    <label>Club/Escuela</label><input id="edit_club" name="club_escuela" type="text">
    <label>Disciplina</label>
    <select id="edit_disciplina" name="disciplina_id">
        <option value="">Seleccionar...</option>
        <?php foreach ($disciplinas as $d): ?>
            <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['nombre']) ?></option>
        <?php endforeach; ?>
    </select>
    <label>Experiencia</label><textarea id="edit_exp" name="experiencia" rows="3"></textarea>
    <label>Foto (URL)</label><input id="edit_foto" name="foto_url" type="url">
    <div style="display:flex;gap:.5rem;justify-content:end;margin-top:1rem;">
      <button type="button" class="cta-button secondary" onclick="cerrarModal()">Cancelar</button>
      <button type="submit" name="editar_maestro" class="cta-button">Guardar</button>
    </div>
  </form>
</div>

<script>
function abrirModalEditar(id, grado, club, exp, foto, disciplina) {
    document.getElementById('edit_maestro_id').value = id;
    document.getElementById('edit_grado').value = grado || '';
    document.getElementById('edit_club').value = club || '';
    document.getElementById('edit_exp').value = exp || '';
    document.getElementById('edit_foto').value = foto || '';
    document.getElementById('modalEditar').style.display = 'flex';
}
function cerrarModal() {
    document.getElementById('modalEditar').style.display = 'none';
}
function guardarEdicion(e) {
    e.preventDefault();
    e.target.submit();
}
</script>

<?php include '../includes/footer.php'; ?>
