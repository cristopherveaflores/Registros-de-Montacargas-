<?php
/*────────────────── conexión ──────────────────*/
require_once("conexion.php");
require_once("funciones.php");


$link = connectToDatabase();

/*─── catálogos para los filtros ─────────────────────────────────*/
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
$USUARIO = $_SESSION['nombre'] ?? $_SESSION['usuario'];
$USUARIO_ID = $_SESSION['uid'];

$tipo  = $_GET['tipo']  ?? '';          // cadena (p.e. "Electrico")
$turno = $_GET['turno'] ?? '';          // id turno  (int)
$fork  = $_GET['fork']  ?? '';          // id monta  (int)

$desde  = $_GET['desde']  ?? ''; 
$hasta  = $_GET['hasta']  ?? '';  


if ($_SESSION['usr_permisos'][3] === "operador") {
    $web_main    = "main_operador";
} else if ($_SESSION['usr_permisos'][3] === "coordinador") {
    $web_main    = "main_coordinador";
} else if ($_SESSION['usr_permisos'][3] === "seguridadhigiene") {
    $web_main    = "main_seguridadHigiene";
}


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


$whereSQL = $where ? ' AND ' . implode(' AND ', $where) : '';

/*─── Paginación ────────────────────────────────*/
$registros_por_pagina = 7;
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if ($pagina_actual < 1) {
    $pagina_actual = 1;
}
$offset = ($pagina_actual - 1) * $registros_por_pagina;

// Guardar una copia de los parámetros y tipos para la consulta de conteo
$count_params = $params;
$count_types = $types;




if ($_SESSION['usr_permisos'][3] === "operador") {
    $USUARIO_NOMBRE = $_SESSION['nombre'];

    $sql = " 
SELECT i.*,
       t.nombre AS turno,
       m.numero,
       m.tipo,
       i.horimetro_inicio AS h_ini,
       i.horimetro_fin    AS h_fin
FROM   inspeccion  i
JOIN   montacargas m ON m.id = i.montacargas_id
JOIN   turnos      t ON t.id = i.turno_id
WHERE  (i.operador_id = ? OR i.operador_reporta = ?)
$whereSQL                     
ORDER  BY i.fecha DESC , i.id DESC
LIMIT  ? OFFSET ?";

    $types   = 'is' . $types;       // el uid es entero, el nombre es string
    $params  = array_merge([$_SESSION['uid'], $USUARIO_NOMBRE], $params);

    // Para el conteo
    $count_sql = "
        SELECT COUNT(i.id) FROM inspeccion i
        JOIN montacargas m ON m.id = i.montacargas_id
        JOIN turnos t ON t.id = i.turno_id
        WHERE (i.operador_id = ? OR i.operador_reporta = ?) $whereSQL";
    $count_types = 'is' . $count_types;
    $count_params = array_merge([$_SESSION['uid'], $USUARIO_NOMBRE], $count_params);

// } else if (in_array($_SESSION['usr_permisos'][3], ["coordinador", "seguridadhigiene"])) {
//     // Para el conteo
//     $count_sql = "
//         SELECT COUNT(i.id)
//         FROM  inspeccion  i
//         JOIN  montacargas m ON m.id = i.montacargas_id
//         JOIN  turnos      t ON t.id = i.turno_id
//         " . ($where ? 'WHERE ' . implode(' AND ', $where) : '');


//     // Para los datos
//     $sql = "
//   SELECT i.*,
//          t.nombre AS turno,
//          m.numero,
//          m.tipo,
//          i.horimetro_inicio AS h_ini,
//          i.horimetro_fin AS h_fin
//   FROM  inspeccion  i
//   JOIN  montacargas m ON m.id = i.montacargas_id
//   JOIN  turnos      t ON t.id = i.turno_id
//   " . ($where ? 'WHERE ' . implode(' AND ', $where) : '') . "
//   ORDER BY i.fecha DESC, i.id DESC
//   LIMIT ? OFFSET ?";
// }

} else if ($_SESSION['usr_permisos'][3] === "coordinador") {
    // Para el rol de coordinador, filtramos las inspecciones para que solo vea
    // las de los operadores que tiene a su cargo.
    // Esto se logra uniendo la tabla de inspecciones con la de usuarios
    // y filtrando por la columna 'lider'.

    // Agregamos la condición del líder al WHERE.
    $where[] = 'u.lider = ?';
    $types .= 's';
    $params[] = $_SESSION['uid'];
    // También para la consulta de conteo
    $count_types .= 's';
    $count_params[] = $_SESSION['uid'];

    $whereSQL = ' WHERE ' . implode(' AND ', $where);

    $count_sql = "SELECT COUNT(i.id) FROM inspeccion i JOIN montacargas m ON m.id = i.montacargas_id JOIN turnos t ON t.id = i.turno_id JOIN usuarios u ON i.operador_id = u.noemp $whereSQL";

    $sql = "SELECT i.*, t.nombre AS turno, m.numero, m.tipo, i.horimetro_inicio AS h_ini, i.horimetro_fin AS h_fin FROM inspeccion i JOIN montacargas m ON m.id = i.montacargas_id JOIN turnos t ON t.id = i.turno_id JOIN usuarios u ON i.operador_id = u.noemp $whereSQL ORDER BY i.fecha DESC, i.id DESC LIMIT ? OFFSET ?";

} else if ($_SESSION['usr_permisos'][3] === "seguridadhigiene") {
    // El rol de seguridad e higiene sigue viendo todos los registros
    $whereSQL = $where ? ' WHERE ' . implode(' AND ', $where) : '';
    $count_sql = "SELECT COUNT(i.id) FROM inspeccion i JOIN montacargas m ON m.id = i.montacargas_id JOIN turnos t ON t.id = i.turno_id $whereSQL";
    $sql = "SELECT i.*, t.nombre AS turno, m.numero, m.tipo, i.horimetro_inicio AS h_ini, i.horimetro_fin AS h_fin FROM inspeccion i JOIN montacargas m ON m.id = i.montacargas_id JOIN turnos t ON t.id = i.turno_id $whereSQL ORDER BY i.fecha DESC, i.id DESC LIMIT ? OFFSET ?";
}

/*─── Contar total de registros para paginación ───*/
$count_stmt = $link->prepare($count_sql);
if ($count_types) {
    $count_stmt->bind_param($count_types, ...$count_params);
}
$count_stmt->execute();
$total_registros = $count_stmt->get_result()->fetch_row()[0];
$total_paginas = ceil($total_registros / $registros_por_pagina);
$count_stmt->close();


/*─── Obtener registros para la página actual ─────*/
$types .= 'ii';
$params[] = $registros_por_pagina;
$params[] = $offset;

$stmt = $link->prepare($sql);
if ($types) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$res = $stmt->get_result();

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todos los registros</title>
    <style>
        .pagination { display: flex; justify-content: center; list-style: none; padding: 0; margin-top: 20px; }
        .pagination li { margin: 0 5px; }
        .pagination a { display: block; padding: 8px 16px; text-decoration: none; color: #09518b; border: 1px solid #ddd; }
        .pagination a.active { background-color: #09518b; color: white; border: 1px solid #09518b; }
        .pagination a:hover:not(.active) { background-color: #ddd; }
    </style>
    <link rel="stylesheet" href="CSS/styleAllRegistros.css">
</head>

<body>

    <h2 style="text-align:center;margin-top:0.5em">Revision diaria de condiciones de montacargas</h2>
    <br>

    <form class="filtros" method="get"
        style="display:flex;flex-wrap:wrap;gap:16px;margin:0 0 1.4em"
        action="<?= $web_main ?>.php"> <!-- ▼ 1: a dónde se envía -->

        <input type="hidden" name="selector"
            value="todos_registros"> <!-- ▼ 2: mantiene la vista -->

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
        <a href="<?= $web_main ?>.php?selector=todos_registros"
            class="btn-limpiar">Limpiar</a>
    </form>


    <?php
    if ($_SESSION['usr_permisos'][3] === "operador") {
        echo '<a class="btn-nuevo" href="' . $web_main . '.php?selector=registrar_inspeccion">+ Nueva inspección</a>';
    }
    ?>

    <table class="styled-tableRegistros">
        <thead>
            <tr>
                <th></th>
                <?php
                if ($_SESSION['usr_permisos'][3] === "coordinador" ) {
                    echo "<th></th>";
                }
                ?>
                <th>Fecha</th>
                <th>Operador Reporta</th>
                <th>Coordinador visto bueno</th>
                <th>Turno</th>
                <th>N. Montacargas</th>
                <th>Tipo</th>
                <th>Horímetro&nbsp;Inicio</th>
                <th>Horímetro&nbsp;Fin</th>
                <!--<th>Estado</th>-->
            </tr>
        </thead>
        <tbody>
            <?php if ($res->num_rows): ?>
        <tbody>
            <?php while ($row = $res->fetch_assoc()):

                    $puedeCerrar =
                        $_SESSION['usr_permisos'][3] === 'operador' &&
                        strcasecmp($row['operador_reporta'], $USUARIO) === 0 &&
                        $row['h_fin'] === null;
            ?>
                <tr>
                    <?php
                    echo "<td style='width: 10%;'>
                            <a href='" . $web_main . ".php?selector=registro_inspeccion&id=" . $row['id'] . "'
                               class='ver-link'>Ver registro</a>
                        </td>";

                    if ($_SESSION['usr_permisos'][3] === "coordinador") {
                        if ($row['coordinador']) {
                            echo "<td style='width: 1%;'>
                                <span class='badge done'>Validado</span>
                            </td>";
                        } else if (!$row['coordinador']) {
                            echo
                            "<td style='width: 1%;'>
                                <button class='validaBtn'
                                    data-id='" . $row['id'] . "'>
                                    Validar
                                </button>
                            </td>
                    ";
                        }
                    }
                    ?>

                    <td style="width: 10%;"><?= formatoFecha($row['fecha']) ?></td>
                    <td style="width: 10%;"><?= htmlspecialchars($row['operador_reporta']) ?></td>
                    <td style="width: 10%;" class="coordCell">
                        <span class="badge <?= $row['coordinador'] ?? 'ongoing' ?>">
                            <?= $row['coordinador'] ?: 'SIN COORDINADOR' ?>
                        </span>
                    </td>

                    <td style="width: 10%;"><?= htmlspecialchars($row['turno']) ?></td>
                    <td style="width: 10%;"><?= htmlspecialchars($row['numero']) ?></td>
                    <td style="width: 10%;"><?= htmlspecialchars($row['tipo']) ?></td>
                    <td style="width: 10%;"><?= $row['h_ini'] ?? '—' ?></td>
                    <td style="width: 10%;" class="hfin"
                        data-id="<?= $row['id'] ?>"
                        data-puede="<?= $puedeCerrar ? 1 : 0 ?>">
                        <?php if ($row['h_fin']): ?>
                            <?= $row['h_fin'] ?>
                        <?php elseif ($puedeCerrar): ?>
                            <button class="btnFin">Capturar&nbsp;fin</button>
                        <?php else: ?>
                            <span class="badge ongoing">SIN HORÍMETRO FIN</span>
                        <?php endif ?>
                    </td>
                    <!--<td>
                            <span class="badge <?= $row['h_fin'] ? 'done' : 'ongoing' ?>">
                                <?= $row['h_fin'] ? 'TERMINADO' : 'EN PROCESO' ?>
                            </span>
                        </td>-->

                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" style="text-align:center">- Sin registros -</td>
            </tr>
        <?php endif; ?>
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

    <!-- ── diálogo horímetro fin ────────────────────────────────── -->
    <div id="dlgFin" class="dlg hidden">
        <div class="dlg-card">
            <h3>Capturar horímetro fin</h3>

            <label class="dlg-label">
                <input style="width: 100%; height: 2.5rem; font-size: 1rem" type="number" id="txtFin" placeholder="Ingresa horímetro fin" required>
            </label>

            <div class="dlg-btns">
                <button id="btnGuardarFin" class="btn-green">Guardar</button>
                <button id="btnCancelFin" class="btn-gray">Cancelar</button>
            </div>
        </div>
    </div>

</body>

</html>
<script src='libs/sweetalert2/sweetalert2.all.min.js'></script>

<script>
    document.addEventListener('DOMContentLoaded', () => {

        document.body.addEventListener('click', e => {
            const btn = e.target.closest('.validaBtn');
            if (!btn) return;

            /* guardamos la fila y el botón para manipularlos después */
            const fila = btn.closest('tr');

            /* deshabilita mientras se envía */
            btn.disabled = true;
            btn.textContent = '...';

            const fd = new FormData();
            fd.append('id', btn.dataset.id);

            fetch('validar_inspeccion.php', {
                method: 'POST',
                body: fd
            })
            .then(r => r.json())
            .then(js => {
                if (js.ok) {
                    /* 1. Cambiamos el botón por un badge "Validado" */
                    const ok = document.createElement('span');
                    ok.className = 'badge done';
                    ok.textContent = 'Validado';
                    btn.parentElement.replaceWith(ok);

                    /* 2. Actualizamos la celda del coordinador */
                    const coordCell = fila.querySelector('.coordCell');
                    if (coordCell) {
                        coordCell.innerHTML = `<span class="badge done">${js.coord}</span>`;
                    }
                } else {
                    Swal.fire({ icon: 'error', title: js.msg || 'No se pudo validar' });
                    btn.disabled = false;
                    btn.textContent = 'Validar';
                }
            })
            .catch(err => {
                Swal.fire({ icon: 'error', title: err.message || 'Error de red' });
                btn.disabled = false;
                btn.textContent = 'Validar';
            });
        });


        /* referencias al diálogo */
        const dlg = document.getElementById('dlgFin');
        const txtFin = document.getElementById('txtFin');
        const btnGuardar = document.getElementById('btnGuardarFin');
        const btnCancel = document.getElementById('btnCancelFin');

        let filaActual = null; // <tr> que estamos editando

        /* ── abrir diálogo ───────────────────────────────────────── */
        document.addEventListener('click', e => {
            const btn = e.target.closest('.btnFin');
            if (!btn) return;

            filaActual = btn.closest('tr');
            txtFin.value = '';
            dlg.classList.remove('hidden');
            txtFin.focus();
        });

        /* ── cancelar ───────────────────────────────────────────── */
        btnCancel.addEventListener('click', () => dlg.classList.add('hidden'));

        /* ── guardar ────────────────────────────────────────────── */
        btnGuardar.addEventListener('click', () => {
            const valor = parseInt(txtFin.value.trim(), 10);
            if (!valor || valor <= 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Valor inválido'
                });
                return;
            }

            const id = filaActual.querySelector('.hfin').dataset.id;
            const fd = new FormData();
            fd.append('id', id);
            fd.append('fin', valor);

            fetch('captura_fin.php', {
                    method: 'POST',
                    body: fd
                })
                .then(r => r.json())
                .then(js => {
                    if (!js.ok) throw new Error(js.msg || 'Error');

                    /* pinta el valor y cierra diálogo */
                    filaActual.querySelector('.hfin').textContent = valor;
                    dlg.classList.add('hidden');
                })
                .catch(err => Swal.fire({
                    icon: 'error',
                    title: err.message || 'Error de red'
                }));
        });

    });
</script>




<?php
$stmt->close();
$link->close();