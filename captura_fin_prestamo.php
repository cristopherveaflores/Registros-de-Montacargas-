<?php
/* captura_fin_prestamo.php */
header('Content-Type: application/json');
date_default_timezone_set('America/Tijuana');
require_once 'conexion.php';
$link = connectToDatabase();
$link->set_charset('utf8mb4');

$id  = intval($_POST['id']  ?? 0);
$fin = trim($_POST['fin']   ?? '');          // ← ahora string (hh:mm)

$horaSistemaFin = date('H:i:s');

if (!$id || $fin === '') {                       // validación
    http_response_code(400);
    echo json_encode(['ok' => false, 'msg' => 'Datos incompletos']);
    exit;
}

/*  nombre de campo correcto + tipos: s s i  */
$stmt = $link->prepare(
    "UPDATE prestamos
      SET hora_final_usuario = ?,
          hora_final_sistema = ?
    WHERE id = ? AND hora_final_usuario IS NULL"
);
$stmt->bind_param('ssi', $fin, $horaSistemaFin, $id);
$stmt->execute();

echo json_encode(['ok' => ($stmt->affected_rows > 0)]);
?>
