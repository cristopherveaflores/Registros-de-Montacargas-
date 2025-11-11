<?php
require_once("conexion.php");
$link = connectToDatabase();

$OPERADOR_ID  = $_SESSION['uid'];          
$OPERADOR_NOM = $_SESSION['nombre']       
    ?? $_SESSION['usuario'];

require 'preguntas.php';
?>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar mantenimiento</title>
    <link rel="stylesheet" href="CSS/Style.css">
    <link rel="stylesheet" href="CSS/styleAllRegistros.css">
    <link rel="stylesheet" href="CSS/styleIndex.css">
</head>

<body>

    <div class="form-wrapper">
        <h2 style="text-align:center;margin-top:.6rem;margin-bottom:2rem">Registro: Entrega de mantenimiento</h2>
        <form action="modulosProcesamientoBD/procesar_mantenimiento.php" method="post" class="inspection-form">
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

            <label>Turno:</label> <!--INVESTIGAR HORARIOS -->
            <select
                name='turno'
                size="1"
                onfocus="this.size=4"
                onblur="this.size=1"
                onchange="this.size=1; this.blur();"
                required oninvalid="this.setCustomValidity('Selecciona un turno')"
                oninput="this.setCustomValidity('')">
                <option value="" disabled selected hidden>Elige turno…</option>";
                <?php

                $sql_ben = "
                    SELECT *
                    FROM turnos
					WHERE status = 'ACTIVO'				
                ";

                $result = mysqli_query($link, $sql_ben) or die('Invalid query Movimientos');

                while ($row = mysqli_fetch_assoc($result)) {
                    echo "
                    <option value='{$row['id']}'>
                        {$row['nombre']}
                    </option>";
                }
                ?>





            </select>

            <label>Número de montacargas:</label>
            <select name="num_Montacargas"
                id="id_Montacargas"
                size="1"
                onfocus="this.size=8"
                onblur="this.size=1"
                onchange="this.size=1; this.blur();"
                required oninvalid="this.setCustomValidity('Selecciona un montacargas')"
                oninput="this.setCustomValidity('')">
                <option value="" disabled selected hidden>Elige montacargas…</option>
                <?php
                $rst = $link->query('SELECT id,numero,marca,depto,accesorio,tipo FROM montacargas');
                while ($row = $rst->fetch_assoc()) {
                    printf(
                        '<option value="%s" data-tipo="%s"> Montacargas %s (%s).</option>',
                        $row['id'],             //
                        $row['tipo'],           // se envía al JS
                        $row['numero'],
                        $row['marca']
                    );
                }
                ?>
            </select>


            <!-- ------------- Bucle por sección -------------------------------->
            <?php
            foreach ($sections as $secName => $items):

                if ($secName === 'Mantenimiento') {

                    /* Sólo creamos el id especial para los dos tipos */
                    $fid = '';
                    if (strcasecmp($secName, 'Electrico') === 0) $fid = 'montacargas-electrico';
                    elseif (strcasecmp($secName, 'Gas') === 0)       $fid = 'montacargas-gas';
            ?>
                    <fieldset<?= $fid ? " id=\"$fid\"" : '' ?> style="<?= $fid ? 'display:none;' : '' ?>">
                        <legend><?= htmlspecialchars($secName) ?></legend>

                        <?php foreach ($items as $p):
                            $name = $p['codigo'];;
                            $id   = $name;
                        ?>

                            <?php if ($p['tipo'] === 'slider'): ?>
                                <!-- ------------ Slider --------------------- -->
                                <div class="checkbox-container">
                                    <label for="<?= $id ?>_slider"><?= $p['etiqueta'] ?>:</label>
                                    <input type="range"
                                        id="<?= $id ?>_slider"
                                        name="<?= $name ?>"
                                        min="<?= $p['slider_min'] ?>"
                                        max="<?= $p['slider_max'] ?>"
                                        step="1" value="50">
                                    <span id="valor<?= $id ?>_slider">50%</span>
                                </div>

                            <?php else: ?>
                                <!-- -------- Checkbox + comentario ---------- -->
                                <div class="checkbox-container">
                                    <div class="checkbox-label">
                                        <label for="<?= $id ?>"><?= $p['etiqueta'] ?>:</label>
                                        <input type="checkbox"
                                            id="<?= $id ?>"
                                            name="<?= $name ?>"
                                            class="toggleCheckbox"
                                            data-target="<?= $id ?>_textarea"
                                            checked>
                                    </div>
                                    <textarea id="<?= $id ?>_textarea"
                                        name="<?= $name ?>_Textarea"
                                        placeholder="Observaciones"
                                        style="display:none;"></textarea>
                                </div>
                            <?php endif; ?>

                    <?php endforeach;
                    } ?>
                    </fieldset>
                <?php endforeach; ?>

                <!-- Signature Card -------------------------------------------->
                 <article class="signature-card">
                        <h3 class="signature-title">Operador que recibe el montacargas</h3>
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


                <!-- Signature Card --------------------------------------------
                <article class="signature-card">
                    <h3 class="signature-title">Responsable entrega</h3>

                    <label class="signature-name">
                        <span>Nombre:</span>
                        <input type="text" name="nombre_Operador_Recibe" id="nombre_Operador_Recibe" />
                    </label>
                </article>
                <!-- /Signature Card ------------------------------------------->

                <!--FIRMAS-->


                <button name="Enviar" class="btn-secundario">Enviar</button>
    </div>
    </form>
    <script src="Script/Script.js"></script>