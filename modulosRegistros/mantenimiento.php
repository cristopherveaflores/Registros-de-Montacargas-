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
} else if ($_SESSION['usr_permisos'][3] === "mantenimiento") {
    $web_main    = "main_mantenimiento";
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
        SELECT id as fork_id, numero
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

if ($turno !== '') {             // ‑‑> t.id = ?
    $where[]  = 't.id = ?';
    $types   .= 'i';
    $params[] = (int)$turno;
}
if ($fork !== '') {
    $where[]  = 'mc.id = ?';
    $types   .= 'i';
    $params[] = (int)$fork;
}
if ($desde !== '') {               // i.fecha >= ?
    $where[]  = 'm.fecha_recibe >= ?';
    $types   .= 's';
    $params[] = $desde;
}
if ($hasta !== '') {               // i.fecha <= ?
    $where[]  = 'm.fecha_recibe <= ?';
    $types   .= 's';
    $params[] = $hasta;
}

$whereSQL = $where ? implode(' AND ', $where) : '';

$final_where_conditions = [];
$final_types = '';
$final_params = [];

if ($_SESSION['usr_permisos'][3] === "mantenimiento") {
    $final_where_conditions[] = 'm.operador_id = ?';
    $final_types .= 'i';
    $final_params[] = $_SESSION['uid'];
}

if ($whereSQL) {
    $final_where_conditions[] = $whereSQL;
    $final_types .= $types;
    $final_params = array_merge($final_params, $params);
}

$final_where_clause = '';
if (!empty($final_where_conditions)) {
    $final_where_clause = 'WHERE ' . implode(' AND ', $final_where_conditions);
}

$empleados = $link->query("
    SELECT tress, nombre
      FROM empleados
     WHERE status = 'ACTIVO'
     ORDER BY nombre")->fetch_all(MYSQLI_ASSOC);


$sql = "
SELECT  m.*,
        mc.numero          AS montacargas,
        mc.tipo            AS tipo_monta,
        t.nombre           AS turno
FROM    mantenimiento m
JOIN    montacargas  mc ON mc.id = m.montacargas_id
JOIN    turnos       t  ON t.id = m.turno_id
$final_where_clause
ORDER BY m.fecha_recibe DESC, m.id DESC
LIMIT 1000";

$stmt = $link->prepare($sql);
if ($final_types) {
    $stmt->bind_param($final_types, ...$final_params);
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
    <link rel="stylesheet" href="CSS/styleAllRegistros.css">
</head>

<body>

    <h2 style="text-align:center;margin-top:0.5em">Entrega de mantenimiento y recepcion del montacargas</h2>
    <br>

    <form class="filtros" method="get"
        style="display:flex;flex-wrap:wrap;gap:16px;margin:0 0 1.4em"
        action="<?= $web_main ?>.php"> <!-- ▼ 1: a dónde se envía -->

        <input type="hidden" name="selector"
            value="mantenimiento"> <!-- ▼ 2: mantiene la vista -->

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
                    <option value="<?= $f['fork_id'] ?>"
                        <?= $f['fork_id'] == $fork ? 'selected' : '' ?>>
                        <?= htmlspecialchars($f['numero']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <!-- ====== FECHA DESDE ====== -->
        <label>Desde fecha recibido
            <input type="date" name="desde"
                value="<?= htmlspecialchars($desde) ?>">
        </label>

        <!-- ====== FECHA HASTA ====== -->
        <label>Hasta fecha recibido
            <input type="date" name="hasta"
                value="<?= htmlspecialchars($hasta) ?>">
        </label>


        <button class="btn-filtrar">Filtrar</button>
        <a href="<?= $web_main ?>.php?selector=mantenimiento"
            class="btn-limpiar">Limpiar</a>
    </form>

    <?php
    if ($_SESSION['usr_permisos'][3] === "mantenimiento") {
        echo '<a class="btn-nuevo" href="' . $web_main . '.php?selector=registrar_mantenimiento">+ Agregar mantenimiento</a>';
    }
    ?>

    <table class="styled-table">
        <thead>
            <tr>
                <th></th>
                <th>Operador que recibe</th>
                <th>Fecha recibido</th>
                <th>Hora recibido</th>
                <th>#Montacargas</th>
                <th>Turno</th>
                <th>Responsable de entrega</th>
                <th>Fecha entrega</th>
                <th>Hora de entrega</th>

            </tr>
        </thead>
        <tbody>
            <?php if ($res->num_rows): ?>
                <?php while ($row = $res->fetch_assoc()): ?>
                    <tr data-id="<?= $row['id'] ?>">
                        <td>
                            <a class="ver-link"
                                href="<?= $web_main ?>.php?selector=registro_mantenimiento&id=<?= $row['id'] ?>">
                                Ver&nbsp;registro</a>
                        </td>

                        <td><?= $row['operador_recibe'] ?></td>
                        <td><?= formatoFecha($row['fecha_recibe']) ?></td>
                        <td><?= $row['hora_recibe'] ?></td>
                        <td style="width:6%;"><?= htmlspecialchars($row['montacargas']) ?></td>
                        <td style="width: 5%;"><?= htmlspecialchars($row['turno']) ?></td>

                        <!-- ① aquí va el botón o el nombre -->
                        <td class="entrega" data-id="<?= $row['id'] ?>">
                            <?php if ($row['responsable_entrega']): ?>
                                <?= htmlspecialchars($row['responsable_entrega']) ?>
                            <?php else: ?>
                                <?php
                                if ($_SESSION['usr_permisos'][3] === "mantenimiento") {
                                    echo '<button class="btnEnt">Registrar entrega</button>';
                                } else {
                                    echo '<span class="badge ongoing">SIN ENTREGA REGISTRADA</span>';
                                }
                                ?>
                            <?php endif ?>
                        </td>

                        <td class="fEntCell">
                            <?= $row['fecha_entrega'] ? formatoFecha($row['fecha_entrega']) : '—' ?>
                        </td>
                        <td class="hEntCell"><?= $row['hora_entrega'] ?? '—' ?></td>
                    </tr>
                <?php endwhile ?>

            <?php endif; ?>
        </tbody>
    </table>
    <!-- ── diálogo entrega ────────────────────────────────────────── -->
    <div id="dlgEntrega" class="dlg hidden">
        <div class="dlg-card">
            <h3>Registrar entrega</h3>

            <label class="dlg-label">
                Responsable&nbsp;de&nbsp;entrega
                <select id="selEmpleado">
                    <option hidden value="">— Selecciona —</option>
                    <?php foreach ($empleados as $e): ?>
                        <option value="<?= $e['tress'] ?>"><?= $e['nombre'] ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <div class="dlg-btns">
                <button id="btnEntregar" class="btn-green">Guardar</button>
                <button id="btnCancel" class="btn-gray">Cancelar</button>
            </div>
        </div>
    </div>

</body>

<script src='libs/sweetalert2/sweetalert2.all.min.js'></script>
<script>
    const dlg = document.getElementById('dlgEntrega');
    const selEmpleado = document.getElementById('selEmpleado');
    const btnGuardar = document.getElementById('btnEntregar');
    const btnCancel = document.getElementById('btnCancel');

    let filaActual = null; // <tr> que se está editando

    /* —— abrir diálogo —— */
    document.addEventListener('click', e => {
        const btn = e.target.closest('.btnEnt');
        if (!btn) return;

        filaActual = btn.closest('tr');
        selEmpleado.selectedIndex = 0;
        dlg.classList.remove('hidden');
    });

    /* —— cancelar —— */
    btnCancel.addEventListener('click', () => dlg.classList.add('hidden'));

    /* —— guardar —— */
    btnGuardar.addEventListener('click', () => {
        const tress = selEmpleado.value;
        const nombre = selEmpleado.options[selEmpleado.selectedIndex]?.text;
        if (!tress) {
            Swal.fire({
                icon: 'error',
                title: 'Selecciona un empleado',
                text: 'Debes seleccionar un empleado para registrar la entrega.'
            });
            return;
        }

        const fd = new FormData();
        fd.append('id', filaActual.dataset.id); // ← id de mantenimiento
        fd.append('emp', tress);

        fetch('actualizar_entrega.php', {
                method: 'POST',
                body: fd
            })
            .then(r => r.json())
            .then(js => {
                if (!js.ok) return alert(js.msg || 'Error');

                /* pinta resultado en la fila */
                const ahora = new Date();
                const fechaTx = ahora.toLocaleDateString('es-MX');
                const horaTx = ahora.toLocaleTimeString('es-MX', {
                    hour: '2-digit',
                    minute: '2-digit'
                });

                filaActual.querySelector('.entrega').textContent = nombre;
                filaActual.querySelector('.fEntCell').textContent = fechaTx;
                filaActual.querySelector('.hEntCell').textContent = horaTx;

                dlg.classList.add('hidden');
            })
            .catch(() => alert('Error de red'));
    });
</script>



</html>
<?php
$stmt->close();
$link->close();
