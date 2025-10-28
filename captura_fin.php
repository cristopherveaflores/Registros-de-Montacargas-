<?php
header('Content-Type: application/json');
require_once 'conexion.php';
$link = connectToDatabase();

$id  = (int)($_POST['id']  ?? 0);
$fin = (int)($_POST['fin'] ?? 0);

if(!$id || !$fin){  // validación
    http_response_code(400);
    echo json_encode(['ok'=>false,'msg'=>'Datos incompletos']);  exit;
}

$stmt = $link->prepare(
   "UPDATE inspeccion
        SET horimetro_fin = ?
    WHERE id = ? AND horimetro_fin IS NULL"
);
$stmt->bind_param('ii', $fin, $id);
$stmt->execute();

echo json_encode(['ok'=> ($stmt->affected_rows>0) ]);
