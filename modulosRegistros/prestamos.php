<?php
/*────────────────── conexión ──────────────────*/
require_once("conexion.php");
require_once("funciones.php");
$link = connectToDatabase();



$USUARIO = $_SESSION['nombre'] ?? $_SESSION['usuario'];
$USUARIO_ID = $_SESSION['uid'];

if ($_SESSION['usr_permisos'][3] === "operador") {
    $web_main    = "main_operador";
} else if ($_SESSION['usr_permisos'][3] === "coordinador") {
    $web_main    = "main_coordinador";
}

$tipos = $link->query("
        SELECT DISTINCT tipo
        FROM   montacargas
        ORDER  BY tipo")->fetch_all(MYSQLI_ASSOC);

$turnos = $link->query("
        SELECT id, nombre
        FROM   turnos
        ORDER  BY id DESC")->fetch_all(MYSQLI_ASSOC);

$forks = $link->query("
        SELECT id, numero
        FROM   montacargas
        ORDER  BY id ASC")->fetch_all(MYSQLI_ASSOC);

/*────────────────── filtros (GET) ─────────────*/
$tipo  = $_GET['tipo']  ?? '';          // cadena (p.e. "Electrico")
$turno = $_GET['turno'] ?? '';          // id turno  (int)
$fork  = $_GET['fork']  ?? '';          // id monta  (int)

$desde  = $_GET['desde']  ?? '';   //  ← NUEVO
$hasta  = $_GET['hasta']  ?? '';   //  ← NUEVO

$where   = [];
$params  = [];
$types   = '';

if ($tipo !== '') {              // ‑‑> m.tipo = ?
    $where[]  = 'm.tipo = ?';
    $types   .= 's';
    $params[] = $tipo;
}

if ($turno !== '') {             // ‑‑> t.id = ?
    $where[]  = 't.id = ?';
    $types   .= 'i';
    $params[] = (int)$turno;
}

if ($fork !== '') {              // ‑‑> m.id = ?
    $where[]  = 'm.id = ?';
    $types   .= 'i';
    $params[] = (int)$fork;
}

if ($desde !== '') {               // i.fecha >= ?
    $where[]  = 'i.fecha >= ?';
    $types   .= 's';
    $params[] = $desde;
}

if ($hasta !== '') {               // i.fecha <= ?
    $where[]  = 'i.fecha <= ?';
    $types   .= 's';
    $params[] = $hasta;
}

/*─── Paginación ────────────────────────────────*/
$registros_por_pagina = 8;
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if ($pagina_actual < 1) {
    $pagina_actual = 1;
}
$offset = ($pagina_actual - 1) * $registros_por_pagina;

$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';
if ($_SESSION['usr_permisos'][3] === "coordinador") {
    $insQ = "
SELECT  i.id                         AS insp_id,
        i.fecha,
        i.operador_reporta           AS operador,  
        t.nombre                     AS turno,      
        m.numero                     AS montacargas,
        m.tipo,

        SUM(p.id IS NOT NULL
          AND p.hora_final_usuario IS NULL) AS abiertos,

        SUM(p.id IS NOT NULL) AS totales  

FROM inspeccion  i
JOIN montacargas m ON m.id = i.montacargas_id
JOIN turnos      t ON t.id = i.turno_id       
LEFT JOIN prestamos p ON p.inspeccion_id = i.id
 $whereSQL
GROUP BY i.id
ORDER BY i.fecha DESC, i.id DESC
LIMIT ? OFFSET ?
";
    $count_sql = "
    SELECT COUNT(i.id)
    FROM inspeccion i
    JOIN montacargas m ON m.id = i.montacargas_id
    JOIN turnos      t ON t.id = i.turno_id
    $whereSQL";


} else if ($_SESSION['usr_permisos'][3] === "operador") {
    $insQ = "
SELECT  i.id                         AS insp_id,
        i.fecha,
        i.operador_reporta           AS operador,  
        t.nombre                     AS turno,      
        m.numero                     AS montacargas,
        m.tipo,

        SUM(p.id IS NOT NULL
          AND p.hora_final_usuario IS NULL) AS abiertos,

        SUM(p.id IS NOT NULL) AS totales  

FROM inspeccion  i
JOIN montacargas m ON m.id = i.montacargas_id
JOIN turnos      t ON t.id = i.turno_id       
LEFT JOIN prestamos p ON p.inspeccion_id = i.id

WHERE i.horimetro_fin IS NULL
 " . ($where ? 'AND ' . implode(' AND ', $where) : '') . "
GROUP BY i.id
ORDER BY i.fecha DESC, i.id DESC
LIMIT ? OFFSET ?
";
    $count_sql = "
    SELECT COUNT(i.id)
    FROM inspeccion i
    JOIN montacargas m ON m.id = i.montacargas_id
    JOIN turnos      t ON t.id = i.turno_id
    WHERE i.horimetro_fin IS NULL 
    " . ($where ? 'AND ' . implode(' AND ', $where) : '');
}

/*─── Contar total de registros para paginación ───*/
$count_stmt = $link->prepare($count_sql);
if ($types) {
    $count_stmt->bind_param($types, ...$params);
}
$count_stmt->execute();
$total_registros = $count_stmt->get_result()->fetch_row()[0];
$total_paginas = ceil($total_registros / $registros_por_pagina);
$count_stmt->close();

/*─── Obtener registros para la página actual ─────*/
$types .= 'ii';
$params[] = $registros_por_pagina;
$params[] = $offset;

$insp_stmt = $link->prepare($insQ);
if ($types) {
    $insp_stmt->bind_param($types, ...$params);
}
$insp_stmt->execute();
$insp = $insp_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

/*‑‑ préstamos de todas ESAS inspecciones en un solo tiro ‑‑*/
$ids = array_column($insp, 'insp_id');
$prestamos = [];

// Solo ejecutar la consulta si hay IDs
if (!empty($ids)) {
    $place = implode(',', array_fill(0, count($ids), '?'));

    $prQ = "
    SELECT  p.* ,
            i.id   AS insp_id,
            m.numero
    FROM   prestamos p
    JOIN   inspeccion  i ON i.id = p.inspeccion_id
    JOIN   montacargas m ON m.id = i.montacargas_id
    WHERE  i.id IN ($place)
    ORDER BY p.inspeccion_id DESC";

    $prStmt = $link->prepare($prQ);
    $prStmt->bind_param(str_repeat('i', count($ids)), ...$ids);
    $prStmt->execute();
    $prestamos = $prStmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

/*‑‑ indexamos préstamos por inspección para pintarlos rápido ‑‑*/
$porInspeccion = [];
foreach ($prestamos as $p) {
    $porInspeccion[$p['insp_id']][] = $p;
}


?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todos los registros</title>
    <link rel="stylesheet" href="CSS/styleAllRegistros.css">
    <style>
        .pagination { display: flex; justify-content: center; list-style: none; padding: 0; margin-top: 20px; }
        .pagination li { margin: 0 5px; }
        .pagination a { display: block; padding: 8px 16px; text-decoration: none; color: #09518b; border: 1px solid #ddd; }
        .pagination a.active { background-color: #09518b; color: white; border: 1px solid #09518b; }
        .pagination a:hover:not(.active) { background-color: #ddd; }
    </style>
</head>

<body>

    <h2 style="text-align:center;margin-top:0.5em">Control de prestamos</h2>
    <br>

    <form class="filtros" method="get"
        style="display:flex;flex-wrap:wrap;gap:16px;margin:0 0 1.4em"
        action="<?= $web_main ?>.php"> <!-- ▼ 1: a dónde se envía -->

        <input type="hidden" name="selector"
            value="prestamos"> <!-- ▼ 2: mantiene la vista -->

        <!-- ====== TIPO ====== -->
        <label>Tipo
            <select name="tipo">
                <option value="">Todos</option>
                <?php foreach ($tipos as $t): ?>
                    <option value="<?= $t['tipo'] ?>"
                        <?= $t['tipo'] === $tipo ? 'selected' : '' ?>>
                        <?= htmlspecialchars($t['tipo']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <!-- ====== TURNO ====== -->
        <label>Turno
            <select name="turno">
                <option value="">Todos</option>
                <?php foreach ($turnos as $tu): ?>
                    <option value="<?= $tu['id'] ?>"
                        <?= $tu['id'] == $turno ? 'selected' : '' ?>>
                        <?= $tu['nombre'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <!-- ====== MONTACARGAS ====== -->
        <label># Montacargas
            <select name="fork">
                <option value="">Todos</option>
                <?php foreach ($forks as $f): ?>
                    <option value="<?= $f['id'] ?>"
                        <?= $f['id'] == $fork ? 'selected' : '' ?>>
                        <?= htmlspecialchars($f['numero']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

         <!-- ====== FECHA DESDE ====== -->
        <label>Desde
            <input type="date" name="desde"
                value="<?= htmlspecialchars($desde) ?>">
        </label>

        <!-- ====== FECHA HASTA ====== -->
        <label>Hasta
            <input type="date" name="hasta"
                value="<?= htmlspecialchars($hasta) ?>">
        </label>


        <button class="btn-filtrar">Filtrar</button>
        <a href="<?= $web_main ?>.php?selector=prestamos"
            class="btn-limpiar">Limpiar</a>
    </form>

    <table class="styled-table">
        <thead>
            <tr>
                <th>#Inspeccion</th>
                <th>#Montacargas</th>
                <th>Operador reporta</th>
                <th>Turno</th>
                <th>Fecha</th>
                <th>Tipo</th>
                <th>Prestamos abiertos</th>
                <th>Prestamos totales</th>
                <th><!-- acción --></th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($insp as $in): ?>
                <tr class="fila-insp" data-id="<?= $in['insp_id'] ?>">
                    <td><?= $in['insp_id'] ?></td>
                    <td><?= $in['montacargas'] ?></td>
                    <td><?= htmlspecialchars($in['operador']) ?></td> <!-- operador -->
                    <td><?= htmlspecialchars($in['turno']) ?></td> <!-- turno -->
                    <td><?= formatoFecha($in['fecha']) ?></td>
                    <td><?= $in['tipo'] ?></td>
                    <td><?= $in['abiertos'] ?></td>
                    <td><?= $in['totales'] ?></td>

                    <td class="acciones">
                        <button class="btnToggle">Ver&nbsp;préstamos</button>
                        <?php
                        if ($_SESSION['usr_permisos'][3] === "operador") {
                            echo '<a class="btn-nuevo" href="' . $web_main . '.php?selector=registrar_prestamo&insp=' . $in['insp_id'] . '">
                        +&nbsp;Agregar&nbsp;préstamo
                    </a>';
                        }
                        ?>
                    </td>

                </tr>

                <!-- sub‑fila con los préstamos (empieza oculta) -->
                <tr class="detalle-insp hidden" id="det<?= $in['insp_id'] ?>">
                    <td colspan="9">
                        <?php if (!empty($porInspeccion[$in['insp_id']])): ?>
                            <table class="sub-table">
                                <thead>
                                    <tr>
                                        <th>Operador que solicita prestamo</th>
                                        <th>Fecha</th>
                                        <th>Inicio</th>
                                        <th>Fin</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($porInspeccion[$in['insp_id']] as $p):
                                        $cerrable = $p['hora_final_usuario'] === NULL
                                            && $p['operador_id'] == $_SESSION['uid']; ?>
                                        <tr>
                                            <td><?= $p['nombre'] ?></td>
                                            <td><?= formatoFecha($p['fecha']) ?></td>
                                            <td class="hfin-prestamos"><?= $p['hora_inicio_sistema'] ?></td>
                                            <td class="hfin-prestamos" data-id="<?= $p['id'] ?>">
                                                <?php if ($p['hora_final_usuario']): ?>
                                                    <?= $p['hora_final_usuario'] ?>
                                                <?php elseif ($cerrable): ?>
                                                    <button class="btnFin">Capturar&nbsp;fin</button>
                                                <?php else: ?>
                                                    <span class="badge ongoing">SIN&nbsp;FIN</span>
                                                <?php endif ?>
                                            </td>

                                            <td><a class="ver-link2"
                                                    href="<?= $web_main ?>.php?selector=registro_prestamo&id=<?= $p['id'] ?>">
                                                    Ver</a></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <em>No hay préstamos aún.</em>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <!-- Controles de paginación -->
    <div class="pagination">
        <?php
        // Construir la URL base para los enlaces de paginación, conservando los filtros
        $query_params = $_GET;
        unset($query_params['pagina']);
        $base_url = $web_main . '.php?' . http_build_query($query_params) . '&';

        if ($pagina_actual > 1) {
            echo "<li><a href='{$base_url}pagina=" . ($pagina_actual - 1) . "'>&laquo;</a></li>";
        }

        $paginas_a_mostrar = 10;
        $mitad = floor($paginas_a_mostrar / 2);

        $inicio = $pagina_actual - $mitad;
        $fin = $pagina_actual + $mitad - 1;

        if ($inicio < 1) {
            $inicio = 1;
            $fin = min($paginas_a_mostrar, $total_paginas);
        }

        if ($fin > $total_paginas) {
            $fin = $total_paginas;
            $inicio = max(1, $total_paginas - $paginas_a_mostrar + 1);
        }

        if ($inicio > 1) {
            echo "<li><a href='{$base_url}pagina=1'>1</a></li>";
            if ($inicio > 2) {
                echo "<li><span>...</span></li>";
            }
        }

        for ($i = $inicio; $i <= $fin; $i++) {
            $active_class = ($i == $pagina_actual) ? 'active' : '';
            echo "<li><a href='{$base_url}pagina=$i' class='$active_class'>$i</a></li>";
        }

        if ($fin < $total_paginas) {
            if ($fin < $total_paginas - 1) {
                echo "<li><span>...</span></li>";
            }
            echo "<li><a href='{$base_url}pagina=$total_paginas'>$total_paginas</a></li>";
        }

        if ($pagina_actual < $total_paginas) {
            echo "<li><a href='{$base_url}pagina=" . ($pagina_actual + 1) . "'>&raquo;</a></li>";
        }
        ?>
    </div>

    <!-- ── diálogo hora fin ─────────────────────────────────────── -->
    <div id="dlgHora" class="dlg hidden">
        <div class="dlg-card">
            <h3>Capturar hora fin</h3>

            <label class="dlg-label">
                Hora actual
                <input style="width: 100%; height: 2.5rem; font-size: 1rem" type="time" id="txtHora" readonly>
            </label>

            <div class="dlg-btns">
                <button id="btnGuardarHora" class="btn-green">Guardar</button>
                <button id="btnCancelHora" class="btn-gray">Cancelar</button>
            </div>
        </div>
    </div>

</body>

</html>

<script src="libs/sweetalert2/sweetalert2.all.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {

  /* ───────────────────  VARIABLES GLOBALES ─────────────────── */
  const dlg        = document.getElementById('dlgHora');
  const txtHora    = document.getElementById('txtHora');
  const btnGuardar = document.getElementById('btnGuardarHora');
  const btnCancel  = document.getElementById('btnCancelHora');

  let filaActual = null;     // <tr> del préstamo cuya hora vamos a cerrar

  /* ───────────────────  CLICK GENERAL ───────────────────────── */
  document.addEventListener('click', e => {

      /* —— 1. Ver / ocultar préstamos —— */
      const tog = e.target.closest('.btnToggle');
      if (tog){
          const fila = tog.closest('.fila-insp');
          const det  = document.getElementById('det' + fila.dataset.id);

          /* alterna visibilidad */
          const visible = det.classList.toggle('hidden') === false;
          fila.classList.toggle('open', visible);

          tog.textContent = visible ? 'Ocultar préstamos' : 'Ver préstamos';
          tog.classList.toggle('on', visible);
          return;            //  ← ya gestionado
      }

      /* —— 2. Capturar FIN —— */
      const btnFin = e.target.closest('.btnFin');
      if (btnFin){
          filaActual = btnFin.closest('tr');

          /* hora actual HH:MM:SS */
          const ahora = new Date();
          txtHora.value = ahora.toLocaleTimeString('en-GB',{
              hour:'2-digit',minute:'2-digit',second:'2-digit'
          });

          dlg.classList.remove('hidden');
      }
  });

  /* —— cancelar diálogo —— */
  btnCancel.addEventListener('click', () => dlg.classList.add('hidden'));

  /* —— guardar hora fin —— */
  btnGuardar.addEventListener('click', () => {

      const celdaFin = filaActual.querySelector('.hfin-prestamos[data-id]');
      const idPrest  = celdaFin.dataset.id;
      const horaFin  = txtHora.value;

      const fd = new FormData();
      fd.append('id',  idPrest);
      fd.append('fin', horaFin);

      fetch('captura_fin_prestamo.php',{method:'POST',body:fd})
        .then(r => r.json())
        .then(js => {
            if (!js.ok) throw new Error(js.msg || 'No se pudo guardar');

            /* pinta la hora y cierra diálogo */
            celdaFin.textContent = horaFin;
            dlg.classList.add('hidden');
        })
        .catch(err=>{
           Swal.fire({icon:'error',title:err.message||'Error de red'});
        });
  });

});
</script>



<?php
$link->close();