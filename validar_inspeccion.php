<?php
header('Content-Type: application/json');
session_start();

/* 1.  Solo coordinadores (mayus/minus da igual)  */
$rol = $_SESSION['usr_permisos'][3] ?? '';
if (strcasecmp($rol, 'coordinador') !== 0){
    http_response_code(403);
    echo json_encode(['ok'=>false,'msg'=>'Solo coordinadores']);
    exit;
}

/* 2.  Conexión  */
require_once 'conexion.php';
$link = connectToDatabase();
$link->set_charset('utf8mb4');

/* 3.  Datos  */
$id = intval($_POST['id'] ?? 0);
if (!$id){
    http_response_code(400);
    echo json_encode(['ok'=>false,'msg'=>'ID faltante']);  exit;
}

$coordinador = $_SESSION['nombre'] ?? $_SESSION['usuario'];

/* 4.  Update (sólo si aún no hay coordinador) */
$stmt = $link->prepare(
   "UPDATE inspeccion SET coordinador = ? WHERE id = ? AND coordinador IS NULL"
);
$stmt->bind_param('si', $coordinador, $id);
$stmt->execute();

echo json_encode([
        'ok'    => $stmt->affected_rows > 0,
        'coord' => $coordinador
]);
