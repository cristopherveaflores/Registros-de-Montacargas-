<?php
require_once("conexion.php");
require_once("funciones.php");
$link = connectToDatabase();

date_default_timezone_set('America/Tijuana');

$OPERADOR_ID  = $_SESSION['uid'];
$OPERADOR_NOM = $_SESSION['nombre']        
    ?? $_SESSION['usuario'];

$idInsp = (int)($_GET['insp'] ?? 0);

/* ===================== datos de la inspección ===================== */
$sqlEnc = "
    SELECT  i.id                 AS insp_id,
            i.fecha,
            i.horimetro_inicio,
            i.horimetro_fin,
            i.operador_reporta,
            i.coordinador AS coordinador_nombre,
            u.lider AS lider_id,
            t.nombre             AS turno,
            m.numero, m.marca, m.tipo, m.depto
    FROM    inspeccion  i
    JOIN    montacargas m ON m.id = i.montacargas_id
    JOIN    usuarios    u ON u.noemp = i.operador_id
    JOIN    turnos      t ON t.id = i.turno_id
    WHERE   i.id = ?                       /* ← id de la inspección */
";
$st = $link->prepare($sqlEnc);
$st->bind_param('i', $idInsp);
$st->execute();
$encRes = $st->get_result()->fetch_assoc();
$st->close();
////////////////// Esta parte del codigo se realiza la busqueda del nombre del coordinador del usuario que este conectado ///////////////
$coordinador_nombre = $encRes['coordinador_nombre'] ?? null;

if (!$coordinador_nombre && !empty($encRes['lider_id'])) {
    $lider_id = $encRes['lider_id'];
    $stmt_coord = $link->prepare("SELECT nombre, apellidos FROM usuarios WHERE noemp = ?");
    $stmt_coord->bind_param('i', $lider_id);
    $stmt_coord->execute();
    $coord_res = $stmt_coord->get_result()->fetch_assoc();
    $coordinador_nombre = explode(" ", trim($coord_res['nombre']))[0] . " " . explode(" ", trim($coord_res['apellidos']))[0]; // con esta funcion se obtiene nombre y apellido
    $stmt_coord->close();
}
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////



require 'preguntas.php';
?>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de prestamo</title>
    <link rel="stylesheet" href="CSS/Style.css">
    <link rel="stylesheet" href="CSS/styleAllRegistros.css">
    <link rel="stylesheet" href="CSS/styleIndex.css">
</head>

<body>

    <div class="form-wrapper" style="width: 100%;">
        <h2 style="text-align:center;margin-top:.6rem;margin-bottom:2rem">Registro: Control de prestamos</h2>
        <form action="modulosProcesamientoBD/procesar_prestamo.php" method="post" class="inspection-form">
            <p style="margin-bottom:2rem; margin-top:1rem"><a class="btn-volver" href="javascript:history.back()">← volver</a></p>
            <div class="checkbox-container">
                <div class="checkbox-label">

                    <!-- ① Campo oculto que seguirá enviándose en ISO -->
                    <input type="hidden" name="fecha" id="fechaHidden">
                    <input type="hidden" name="Hora" id="horaHidden">

                    <label>Fecha:</label>
                    <!-- ② Campo de solo lectura en el formato que quieres mostrar -->
                    <input type="text" id="fechaDisplay" readonly>

                </div>
            </div>
            <?php if ($idInsp): ?>
                <article class="signature-card">
                    <input type="hidden" name="inspeccion_id" value="<?= $idInsp ?>">
                    <p><strong>Está agregando un préstamo a la inspección #<?= $idInsp ?>:</strong></p>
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
                                <?= htmlspecialchars(trim($coordinador_nombre)) ?: '-' ?>
                            </td>
                        </tr>
                    </table>
                </article>

            <?php else: ?>
                <!-- desplegable para elegir inspección abierta -->
                <label>Elige inspección abierta:</label>
                <select name="inspeccion_id" required
                    onfocus="this.size=8" onblur="this.size=1"
                    onchange="this.size=1;this.blur();">
                    <option hidden value="">— Selecciona —</option>
                    <?php while ($r = $open->fetch_assoc()): ?>
                        <option value="<?= $r['insp_id'] ?>">
                            <?= $r['numero'] . ' | ' . $r['marca'] . ' | ' . $r['tipo'] . ' | ' . formatoFecha($r['fecha']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            <?php endif; ?>


            <!-- Signature Card -------------------------------------------->
            <article class="signature-card">
                <h3 class="signature-title">Operador que dara de alta prestamo</h3>
                <label class="signature-name">
                    <span>Nombre:</span>

                    <!-- visible para la persona que llena el parte -->
                    <input type="text"
                        value="<?= htmlspecialchars($OPERADOR_NOM) ?>"
                        readonly style="background:#e9ecef;cursor:not-allowed">

                    <!-- se envía a BD; nadie lo puede alterar -->
                    <input type="hidden" name="operador_nom"
                        value="<?= htmlspecialchars($OPERADOR_NOM) ?>">
                    <input type="hidden" name="operador_id"
                        value="<?= $OPERADOR_ID ?>">
                </label>
            </article>
            <!-- /Signature Card ------------------------------------------->
            <!--FIRMAS-->

            <fieldset> <!--HORA-->
                <legend>Hora</legend>

                <div class="checkbox-container">
                    <div class="checkbox-label">
                        <label>Al momento de enviar el formulario, se capturará la hora actual.</label>
                        <!-- <input type='time' class='horimetro_Inicio' name='hora_inicio' disabled
                                value="<?= date('H:i') ?>">-->
                        <!--<label>Inicio:
                            <input type="time" name="horimetro_Inicio">
                        </label>-->

                        <!--<label>Fin:
                                <input type="number" name="horimetro_Fin">
                            </label>-->
                    </div>
                </div>
            </fieldset> <!--HORA-->

            <fieldset> <!--OBSERVACIONES REVISAR-->
                <legend>Comentarios</legend>
                <textarea class="inputComentarios" name="Observaciones_Comentarios" placeholder="No obligatorio"></textarea>


            </fieldset> <!--OBSERVACIONES REVISAR-->




            <button name="Enviar" class="btn-secundario">Enviar</button>
    </div>
    </form>
    <script src="Script/Script.js"></script>    