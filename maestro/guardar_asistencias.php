<?php
require_once "../includes/auth.php";
require_once "../includes/database.php";
require_once "../includes/config.php";

protegerRuta("maestro");

$db = new Database();
$conn = $db->getConnection();

// Maestro logueado
$usuario_id = $_SESSION['user_id'];

// Verificar maestro
$maestro = $db->fetch("
    SELECT id 
    FROM maestros 
    WHERE usuario_id = :uid LIMIT 1
", ['uid' => $usuario_id]);

if (!$maestro) {
    die("Error: Maestro no encontrado.");
}

$maestro_id = $maestro['id'];

/* ============================================================
   VALIDACIÓN DE FORMULARIO
   ============================================================ */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('asistencias.php');
    exit;
}

// Datos enviados
$clase_id = (int)$_POST['clase_id'];
$fecha_asistencia = $_POST['fecha_asistencia'] ?? date("Y-m-d");
$hora_asistencia = date("H:i:s");

$estados = $_POST['estado'] ?? [];
$observaciones = $_POST['observaciones'] ?? [];

/* ============================================================
   OBTENER DISCIPLINA DE LA CLASE
   ============================================================ */
$clase = $db->fetch("
    SELECT disciplina_id 
    FROM horarios 
    WHERE id = :cid
", ['cid' => $clase_id]);

if (!$clase) {
    die("Error: Clase no válida.");
}

$disciplina_id = $clase['disciplina_id'];

/* ============================================================
   REGISTRAR CADA ASISTENCIA
   ============================================================ */

foreach ($estados as $estudiante_id => $estado) {

    $obs = isset($observaciones[$estudiante_id]) ? trim($observaciones[$estudiante_id]) : null;

    $db->insert("asistencias", [
        "estudiante_id" => $estudiante_id,
        "disciplina_id" => $disciplina_id,
        "maestro_id"    => $maestro_id,
        "fecha"         => $fecha_asistencia,
        "hora"          => $hora_asistencia,
        "estado"        => $estado,
        "observaciones" => $obs,
        "registrado_por"=> $usuario_id
    ]);
}

/* ============================================================
   REDIRECCIÓN FINAL
   ============================================================ */
header("Location: asistencias.php?exito=1");
exit;
