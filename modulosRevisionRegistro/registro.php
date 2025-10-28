<?php
/*─── conexión ───────────────────────────*/

require_once 'conexion.php';
require_once("funciones.php");
$link = connectToDatabase();
$link->set_charset('utf8mb4');

if ($_SESSION['usr_permisos'][3] === "operador") {
  $web_main    = "main_operador";
} else if ($_SESSION['usr_permisos'][3] === "coordinador") {
  $web_main    = "main_coordinador";
}

/*─── id de inspección ────────────────────*/
$id = intval($_GET['id'] ?? 0);
if (!$id) {
  die('ID inválido');
}

/*─── encabezado + montacargas + turno ────*/
$sql = "
  SELECT i.*, m.*, t.nombre AS turno
  FROM   inspeccion i
  JOIN   montacargas m ON m.id = i.montacargas_id
  JOIN   turnos      t ON t.id = i.turno_id
  WHERE  i.id = ?
";
$enc = $link->prepare($sql);
$enc->bind_param('i', $id);
$enc->execute();
$encRes = $enc->get_result()->fetch_assoc();
$tipoEquipo = strtolower($encRes['tipo']);  //  electrico  ó  gas
if (!$encRes) {
  die('Registro no encontrado');
}

/*─── respuestas agrupadas por sección ────*/
$resp = [];
$sql = "
  SELECT p.seccion, p.etiqueta, p.tipo,
         ri.valor_bool, ri.valor_slider, ri.comentario
  FROM   preguntas p
  LEFT JOIN respuestas_inspeccion ri
         ON ri.pregunta_id  = p.id
        AND ri.inspeccion_id = ?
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
  <title>Detalle de registro</title>
  <!-- CSS del layout general (menú / header) -->
  <link rel="stylesheet" href="CSS/styleIndex.css">
  <!-- CSS de tablas/badges del módulo de registros -->
  <link rel="stylesheet" href="CSS/styleAllRegistros.css">
</head>

<body>

  <!-- zona de contenido ESPECÍFICA -->
  <div id="content">
    <h2 style="text-align:center;margin-top:.6rem;margin-bottom:2rem">Detalle de registro: Revision Diaria Montacargas</h2>

    <!-- —— DATOS GENERALES —— -->
    <h3>Datos generales</h3>
    <table class="styled-table" id="tblGenerales">
      <tr>
        <th>Fecha</th>
        <td><?= formatoFecha($encRes['fecha']) ?></td>
        <th>Turno</th>
        <td><?= $encRes['turno'] ?></td>
      </tr>

      <tr>
        <th># Montacargas</th>
        <td><?= $encRes['numero'] ?></td>
        <th>Tipo</th>
        <td><?= $encRes['tipo'] ?></td>
      </tr>

      <tr>
        <th>Marca</th>
        <td><?= $encRes['marca'] ?></td>
        <th>Departamento</th>
        <td><?= $encRes['depto'] ?></td>
      </tr>

      <tr>
        <th>Horímetro inicio</th>
        <td><?= $encRes['horimetro_inicio'] ?? '—' ?></td>

        <th>Horímetro fin</th>
        <td id="tdFin">
          <?php if ($encRes['horimetro_fin']): ?>
            <?= $encRes['horimetro_fin'] ?>
          <?php else: ?>
            —
          <?php endif; ?>
        </td>
      </tr>
    </table>


    <!-- —— RESPONSABLES —— -->
    <br>
    <h3>Responsables</h3>
    <table class="styled-table">
      <tr>
        <th>Operador Reporta</th>
        <th>Coordinador</th>
      </tr>
      <tr>
        <td> <?= $encRes['operador_reporta'] ?></td>
        <td id="tdCoord">
          <?= $encRes['coordinador'] ?: '—' ?>
        </td>
      </tr>
    </table>

    <!-- —— RESPUESTAS POR SECCIÓN —— -->
    <?php foreach ($resp as $sec => $items): {

        if ($tipoEquipo === 'electrico' && strcasecmp($sec, 'Gas') === 0) continue;
        if ($tipoEquipo === 'gas'       && strcasecmp($sec, 'Electrico') === 0) continue;

        if ($sec === 'Mantenimiento') {
          continue; // no se muestra la sección de Mantenimiento
        }
      } ?>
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
                  echo ($it['valor_bool'] == 1)
                    ? '<span class="bad">Insatisfactorio</span>'
                    : '<span class="good">Satisfactorio</span>';
                }
                ?>
              </td>
              <td><?= $it['comentario'] ? htmlspecialchars($it['comentario']) : '—' ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endforeach; ?>

    <!-- —— OBSERVACIONES —— -->
    <?php if (trim($encRes['observaciones'])): ?>
      <br>
      <h3>Observaciones generales</h3>
      <br>
      <p style="background:#fff;padding:1rem;border:1px solid #d1d5db;border-radius:8px">
        <?= nl2br(htmlspecialchars($encRes['observaciones'])) ?>
      </p>
    <?php else: ?>
      <br>
      <h3>Observaciones generales</h3>
      <br>
      <p style="background:#fff;padding:1rem;border:1px solid #d1d5db;border-radius:8px"> No se registraron observaciones generales.</p>
    <?php endif; ?>
    <br>
    <?php
    echo '<br><h3>Localización de daños en equipo</h3><br>';
    $pattern = "imgsLocalizacion/{$id}_inspeccion_localizacionDaniosMontacargas_*.png";
    $files   = glob($pattern);
    natcasesort($files);                      // 1-2-3 ordenados

    if ($files) {
      echo '<div class="forklift-gallery">';
      foreach ($files as $f) {
        $base = basename($f);
        echo "
          <figure >
            <img src='imgsLocalizacion/$base' alt='Daños {$base}'>
          </figure>";
      }
      echo '</div>';
    } else {
      echo '<p>No se registró localización gráfica de daños.</p><br><br>';
    }
    ?>
    
    <div class="acciones">
      <a class="btn-volver"
        href="<?= $web_main ?>.php?selector=todos_registros">←volver</a>

      <?php
      /* Solo para coordinadores y mientras no se haya validado */
      if (
        ($_SESSION['usr_permisos'][3] ?? '') === 'coordinador' &&
        empty($encRes['coordinador'])
      ) {
        echo "
        <button id='btnValidar'
                class='validaBtn'
                data-id='{$id}'>
            Validar inspección
        </button>";
      }
      ?>
    </div>

  </div><!-- /#content -->

  <script>
    document.addEventListener('DOMContentLoaded', () => {

      const btn = document.getElementById('btnValidar');
      if (!btn) return; // el botón sólo existe para coordinadores

      btn.addEventListener('click', () => {

        /* deshabilita mientras se envía */
        btn.disabled = true;

        const fd = new FormData();
        fd.append('id', btn.dataset.id);

        fetch('validar_inspeccion.php', {
            method: 'POST',
            body: fd
          })
          .then(r => r.json())
          .then(js => {

            if (js.ok) {

              /* 1. sustituimos el botón por la etiqueta “Validado” */
              const ok = document.createElement('span');
              ok.className = 'badge done';
              ok.textContent = 'Validado';
              btn.replaceWith(ok);

              /* 2. escribimos el nombre del coordinador en la tabla */
              const celda = document.getElementById('tdCoord');
              if (celda) celda.textContent = js.coord;

            } else {
              alert(js.msg || 'No se pudo validar');
              btn.disabled = false;
            }

          })
          .catch(() => {
            alert('Error de red');
            btn.disabled = false;
          });
      });

    });
  </script>

</body>

</html>


<?php $link->close(); ?>