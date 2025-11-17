<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/database.php';

if (!$auth->isLoggedIn() || !$auth->hasPermission(ROLE_TEACHER)) {
    redirect('../index.html');
}

$db = new Database();
$maestro_id = obtener_maestro_actual(); // Función que obtiene el ID del maestro logueado

// Registrar asistencia
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar_asistencia'])) {
    $db->insert('asistencias', [
        'estudiante_id' => $_POST['estudiante_id'],
        'disciplina_id' => $_POST['disciplina_id'],
        'maestro_id' => $maestro_id,
        'fecha' => $_POST['fecha'],
        'hora' => $_POST['hora'],
        'estado' => $_POST['estado'],
        'observaciones' => $_POST['observaciones'],
        'registrado_por' => $_SESSION['user_id']
    ]);
    
    $success = "Asistencia registrada exitosamente";
}

// Obtener estudiantes y disciplinas para el formulario
$estudiantes = $db->fetchAll("
    SELECT e.id, u.nombre, u.apellido 
    FROM estudiantes e 
    JOIN usuarios u ON e.usuario_id = u.id 
    WHERE e.activo = 1
");

$disciplinas = $db->fetchAll("SELECT * FROM disciplinas WHERE activa = 1");
?>

<!-- Formulario para registrar asistencias -->