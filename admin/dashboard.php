<?php
require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/auth.php';

// Autenticación ADMIN
$auth = new Auth();

if (!$auth->isLoggedIn() || !$auth->hasPermission(ROLE_ADMIN)) {
    redirect('../login.php');
    exit;
}

$db = new Database();

/* ======================================================
   📌 MÉTRICAS PARA EL PANEL
   ====================================================== */

// Estadísticas básicas
$total_estudiantes = $db->fetch("SELECT COUNT(*) AS total FROM estudiantes WHERE activo = 1")['total'] ?? 0;
$total_maestros    = $db->fetch("SELECT COUNT(*) AS total FROM maestros WHERE activo = 1")['total'] ?? 0;
$total_disciplinas = $db->fetch("SELECT COUNT(*) AS total FROM disciplinas WHERE activo = 1")['total'] ?? 0;

// Finanzas
$finanzas = $db->fetch("
    SELECT 
        SUM(CASE WHEN estado_pago = 'pagado' THEN monto END) AS total_pagado,
        SUM(CASE WHEN estado_pago = 'pendiente' THEN monto END) AS total_pendiente,
        COUNT(*) AS total_registros
    FROM pagos
");
?>

<?php include '../includes/header.php'; ?>
<link rel="stylesheet" href="../assets/css/admin.css">

<div class="container">

    <h1>Panel de Administración</h1>

    <!-- ======================================================
         📌 TARJETAS PRINCIPALES
         ====================================================== -->
    <div class="features-grid">

        <!-- Estadísticas -->
        <div class="feature-card">
            <h3>📊 Estadísticas Generales</h3>
            <p><strong>Estudiantes:</strong> <?= $total_estudiantes ?></p>
            <p><strong>Maestros:</strong> <?= $total_maestros ?></p>
            <p><strong>Disciplinas:</strong> <?= $total_disciplinas ?></p>
        </div>

        <!-- Acciones rápidas -->
        <div class="feature-card">
            <h3>🚀 Acciones Rápidas</h3>

            <div style="display:flex;flex-direction:column;gap:.6rem;margin-top:1rem;">
                <a href="estudiantes.php" class="cta-button">Gestionar Estudiantes</a>
                <a href="gestion_maestros.php" class="cta-button secondary">Gestionar Maestros</a>
                <a href="gestion_disciplinas.php" class="cta-button secondary">Gestionar Disciplinas</a>
                <a href="gestion_horarios.php" class="cta-button secondary">Gestionar Horarios</a>
                <a href="pagos.php" class="cta-button secondary">Gestionar Pagos</a>
                <a href="../perfil.php" class="cta-button secondary">Mi Perfil</a>
            </div>
        </div>

    </div>

    <hr style="margin:2rem 0;border-color:#333;">

    <!-- ======================================================
         💰 Finanzas — HU-006 Cumplido
         ====================================================== -->
    <h2>💰 Reporte Financiero</h2>

    <div class="features-grid">

        <div class="feature-card">
            <h3>💵 Resumen Financiero</h3>
            <p><strong>Total Recaudado:</strong> Bs <?= $finanzas['total_pagado'] ?? 0 ?></p>
            <p><strong>Total Pendiente:</strong> Bs <?= $finanzas['total_pendiente'] ?? 0 ?></p>
            <p><strong>Pagos Registrados:</strong> <?= $finanzas['total_registros'] ?? 0 ?></p>
        </div>

        <div class="feature-card">
            <h3>📄 Exportar Reportes</h3>
            <a href="reportes_financieros.php" class="cta-button" style="margin-top:1rem;">📕 Ver Reportes</a>
        </div>

    </div>

</div>

<?php include '../includes/footer.php'; ?>
