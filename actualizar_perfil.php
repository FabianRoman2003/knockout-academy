<?php
require_once 'includes/config.php';
require_once 'includes/database.php';
require_once 'includes/auth.php';

$auth = new Auth();
if (!$auth->isLoggedIn()) {
    redirect('login.php');
    exit;
}

$db = new Database();

try {
    $usuario_id = $_POST['usuario_id'];

    // Actualizar tabla usuarios
    $db->update('usuarios', [
        'nombre' => $_POST['nombre'],
        'apellido' => $_POST['apellido'],
        'email' => $_POST['email'],
        'telefono' => $_POST['telefono'],
        'fecha_nacimiento' => $_POST['fecha_nacimiento']
    ], 'id = :id', ['id' => $usuario_id]);

    // Ver rol actual
    $usuario = $db->fetch("SELECT rol FROM usuarios WHERE id = :id", ['id' => $usuario_id]);

    // =====================================
    //     SI ES ESTUDIANTE → UPDATE
    // =====================================
    if ($usuario['rol'] === 'estudiante') {
        $db->update('estudiantes', [
            'ci' => $_POST['ci'],
            'contacto_emergencia' => $_POST['contacto_emergencia'],
            'telefono_emergencia' => $_POST['telefono_emergencia'],
            'observaciones' => $_POST['observaciones']
        ], 'usuario_id = :id', ['id' => $usuario_id]);
    }

    // =====================================
    //     SI ES MAESTRO → UPDATE
    // =====================================
    if ($usuario['rol'] === 'maestro') {
        $db->update('maestros', [
            'grado' => $_POST['grado'],
            'club_escuela' => $_POST['club_escuela'],
            'experiencia' => $_POST['experiencia'],
            'biografia' => $_POST['biografia'],
            'foto_url' => $_POST['foto_url']
        ], 'usuario_id = :id', ['id' => $usuario_id]);
    }

    redirect('perfil.php?ok=1');
    exit;

} catch (Exception $e) {
    echo "Error al actualizar perfil: " . $e->getMessage();
}
