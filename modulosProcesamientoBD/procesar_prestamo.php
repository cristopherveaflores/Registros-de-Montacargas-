<?php
/* procesar_prestamo.php
   ─────────────────────────────────────────────────── */
require_once '../conexion.php';
$link = connectToDatabase();
$link->set_charset('utf8mb4');

date_default_timezone_set('America/Tijuana');

/* 1.  DATOS BÁSICOS ---------------------------------------------------- */
$insp_id        = (int)($_POST['inspeccion_id']      ?? 0);
$montacargas_id = (int)($_POST['num_Montacargas']    ?? 0);

$fecha          = $_POST['fecha'] ?? date('Y-m-d');
$horaSisIni     = date('H:i:s');

$comentarios    = trim($_POST['Observaciones_Comentarios'] ?? '');
$nombre         = trim($_POST['operador_nom']  ?? '');
$operador_id    = (int)($_POST['operador_id'] ?? 0);

/* ── si llega la inspección, averiguamos el montacargas allí mismo ── */
if ($insp_id && !$montacargas_id) {
    $q = $link->prepare("SELECT montacargas_id FROM inspeccion WHERE id = ?");
    $q->bind_param('i', $insp_id);
    $q->execute();
    $q->bind_result($montacargas_id);
    $q->fetch();
    $q->close();
}

/* VALIDACIÓN rápida */
if (!$insp_id || !$montacargas_id || !$operador_id || $nombre === '') {
    die('Faltan datos obligatorios');
}

/* 2.  INSERT ----------------------------------------------------------- */
$stmt = $link->prepare("
   INSERT INTO prestamos
          (inspeccion_id,
           montacargas_id,
           nombre, operador_id,
           fecha,
           hora_inicio_sistema,
           comentarios)
   VALUES (?,?,?,?,?,?,?)");

$stmt->bind_param(
    'iisisss',
    $insp_id,
    $montacargas_id,
    $nombre,
    $operador_id,
    $fecha,
    $horaSisIni,
    $comentarios
);

if (!$stmt->execute()) {
    die('Error al guardar préstamo: ' . $stmt->error);
}

$stmt->close();
$link->close();

/* 3.  REDIRECCIÓN ------------------------------------------------------ */
header('Location: ../main_operador.php?selector=prestamos');
exit;
