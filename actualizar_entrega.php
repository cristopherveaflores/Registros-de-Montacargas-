<?php
require_once 'conexion.php';
$link = connectToDatabase();
$link->set_charset('utf8mb4');

$idMnt = (int)($_POST['id']  ?? 0);
$tress = (int)($_POST['emp'] ?? 0);

if (!$idMnt || !$tress){
   echo json_encode(['ok'=>false,'msg'=>'Parámetros inválidos']); exit;
}

/* ① nombre del empleado */
$emp = $link->prepare("SELECT nombre FROM empleados WHERE tress=? AND status='ACTIVO'");
$emp->bind_param('i',$tress);
$emp->execute();
$nombre = $emp->get_result()->fetch_column();
$emp->close();

if (!$nombre){
   echo json_encode(['ok'=>false,'msg'=>'Empleado no encontrado']); exit;
}

/* ② actualizamos mantenimiento */
$upd = $link->prepare("
   UPDATE mantenimiento
      SET responsable_entrega = ? ,
          fecha_entrega       = CURDATE(),
          hora_entrega        = CURTIME()
    WHERE id = ?");
$upd->bind_param('si',$nombre,$idMnt);
$ok = $upd->execute();
$upd->close();

echo json_encode(['ok'=>$ok]);
