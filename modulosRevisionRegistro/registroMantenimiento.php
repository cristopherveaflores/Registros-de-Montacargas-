<?php
/*─── conexión ───────────────────────────*/
require_once 'conexion.php';
require_once("funciones.php");
$link = connectToDatabase();
$link->set_charset('utf8mb4');

/*─── id de inspección ────────────────────*/
$id = intval($_GET['id'] ?? 0);
if (!$id) {
  die('ID inválido');
}

/*─── encabezado + montacargas + turno ────*/
$sql = "
  SELECT m.*, t.nombre AS turno
  FROM   mantenimiento m
  JOIN   turnos      t ON t.id = m.turno_id
  WHERE  m.id = ?
";
$enc = $link->prepare($sql);
$enc->bind_param('i', $id);
$enc->execute();
$encRes = $enc->get_result()->fetch_assoc();
if (!$encRes) {
  die('Registro no encontrado');
}

/*─── respuestas agrupadas por sección ────*/
$resp = [];
$sql = "
  SELECT p.seccion, p.etiqueta, p.tipo,
         rm.valor_bool, rm.comentario
  FROM   preguntas p
  LEFT JOIN respuestas_mantenimiento rm
         ON rm.pregunta_id  = p.id
        AND rm.mantenimiento_id = ?
  ORDER BY  p.id ASC
";
$stmt = $link->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
$r = $stmt->get_result();
while ($row = $r->fetch_assoc()) {
  $resp[$row['seccion']][] = $row;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detalle de registro</title>
  <!-- CSS del layout general (menú / header) -->
  <link rel="stylesheet" href="CSS/styleIndex.css">
  <!-- CSS de tablas/badges del módulo de registros -->
  <link rel="stylesheet" href="CSS/styleAllRegistros.css">
</head>

<body>

    <!-- zona de contenido ESPECÍFICA -->
    <div id="content">
      <h2 style="text-align:center;margin-top:.6rem;margin-bottom:2rem">Detalle de registro: Mantenimiento</h2>

      <!-- —— DATOS GENERALES —— -->
      <h3>Datos generales</h3>
      <table class="styled-table">
        <tr>
          <th></th>
          <th>Turno</th> <td><?= $encRes['turno'] ?></td>          
        </tr>
        <tr>
          <th>Fecha recibe</th>
          <td><?= formatoFecha($encRes['fecha_recibe']) ?></td>
          <th>Fecha entrega</th>
          <td><?= $encRes['fecha_entrega'] ? formatoFecha($encRes['fecha_entrega']) : '—' ?></td>
        </tr>
        <tr>
          <th>Hora recibido</th>
          <td><?= $encRes['hora_recibe'] ?? '—' ?></td>
          <th>Hora entrega</th>
          <td><?= $encRes['hora_entrega'] ?? '—' ?></td>
        </tr>
      </table>

      <!-- —— RESPONSABLES —— -->
      <br>
      <h3>Responsables</h3>
      <table class="styled-table">
        <tr>
          <th>Operador que recibe el montacargas</th>
          <th>Responsable de entrega de Montacargas</th>
        </tr>
        <tr>
          <td><?= $encRes['operador_recibe'] ?></td>
          <td><?= $encRes['responsable_entrega'] ?? '—' ?></td>
        </tr>
      </table>

      <!-- —— RESPUESTAS POR SECCIÓN —— -->
      <?php foreach ($resp as $sec => $items): {

          if ($sec === 'Mantenimiento') {

      ?>
            <br>
            <h3><?= htmlspecialchars($sec) ?></h3>
            <table class="styled-table">
              <thead>
                <tr>
                  <th>Puntos a revisar</th>
                  <th style="width:110px">Funcionamiento</th>
                  <th>Observaciones</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($items as $it): ?>
                  <tr>
                    <td><?= $it['etiqueta'] ?></td>
                    <td>
                      <?php
                      if ($it['tipo'] === 'slider') {
                        echo $it['valor_slider'] !== null ? $it['valor_slider'] . '%' : '—';
                      } else { // checkbox
                        echo ($it['valor_bool'] === 1)
                          ? '<span class="bad">Insatisfactorio</span>'
                          : '<span class="good">Satisfactorio</span>';
                      }
                      ?>
                    </td>
                    <td><?= $it['comentario'] ? htmlspecialchars($it['comentario']) : '—' ?></td>
                  </tr>
                <?php endforeach;  ?>
              </tbody>
            </table>
      <?php }
        }
      endforeach; ?>

      <p style="margin-top:2rem"><a class="btn-volver" href="javascript:history.back()">← volver</a></p>
    </div><!-- /#content -->
</body>

</html>
<?php $link->close(); ?>