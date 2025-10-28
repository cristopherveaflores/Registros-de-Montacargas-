<?php
require_once("conexion.php");
$link = connectToDatabase();

if (!isset($_SESSION['uid'])) {
    header('Location: login.php');
    exit;
}
$OPERADOR_ID  = $_SESSION['uid'];          
$OPERADOR_NOM = $_SESSION['nombre']        
    ?? $_SESSION['usuario'];

require 'preguntas.php';
?>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inspección de montacargas</title>
    <link rel="stylesheet" href="CSS/Style.css">
    <link rel="stylesheet" href="CSS/styleIndex.css">
    <link rel="stylesheet" href="CSS/styleAllRegistros.css">
</head>

<body>
    <div class="form-wrapper">
        <h2 style="text-align:center;margin-top:.6rem;margin-bottom:2rem">Registro: Inspeccion condiciones de montacargas</h2>
        <form action="modulosProcesamientoBD/procesar.php" method="post" class="inspection-form">

            <p style="margin-bottom:2rem; margin-top:1rem"><a class="btn-volver" href="main_operador.php?selector=todos_registros">← volver</a></p>
            <div class="checkbox-container">
                <div class="checkbox-label">

                    <!--  Campo oculto que seguirá enviándose en ISO -->
                    <input type="hidden" name="fecha" id="fechaHidden">
                    <input type="hidden" name="Hora" id="horaHidden">

                    <label>Fecha:</label>
                    <!--  Campo de solo lectura en el formato que quieres mostrar -->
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
                        '<option value="%s" data-tipo="%s">%s — %s — %s — %s — %s</option>',
                        $row['id'],             //
                        $row['tipo'],           // se envía al JS
                        $row['numero'],
                        $row['marca'],
                        $row['depto'],
                        $row['accesorio'],
                        $row['tipo']
                    );
                }
                ?>
            </select>


            <!--<label>Tipo de montacargas:</label>
                <select name="tipo_Montacargas" id="tipo_Montacargas" required>
                    <option value="" selected disabled>Selecciona una opción</option>
                    <option value="Electrico">Eléctrico</option>
                    <option value="Gas">Gas</option>
                </select>-->

            <fieldset> <!--HORIMETRO-->
                <legend>Horimetro</legend>

                <div class="checkbox-container">
                        <label>Inicio:
                            <input type="number" name="horimetro_Inicio" class="horimetro"
                            placeholder="Horimetro de inicio"
                            required oninvalid="this.setCustomValidity('Ingresa el horimetro de inicio')"
                            oninput="this.setCustomValidity('')">
                        </label>
                </div>
            </fieldset> <!--HORIMETRO-->

            <!-- =========  BLOQUE A OCULTAR HASTA ELEGIR MONTACARGAS  ========= -->
            <div id="bloque‑inspeccion" class="hidden">
                <!-- ------------- Bucle por sección -------------------------------->
                <?php
                foreach ($sections as $secName => $items):

                    /* Sólo creamos el id especial para los dos tipos */
                    $fid = '';

                    if (strcasecmp($secName, 'Electrico') === 0) $fid = 'montacargas-electrico';
                    elseif (strcasecmp($secName, 'Gas') === 0)       $fid = 'montacargas-gas';

                    if ($secName === 'Mantenimiento') {
                        continue;
                    }
                ?>
                    <br>
                    <fieldset<?= $fid ? " id=\"$fid\"" : '' ?> style="<?= $fid ? 'display:none;' : '' ?>">

                        <legend><?= htmlspecialchars($secName) ?></legend>
                        <?php foreach ($items as $p):
                            $name = $p['codigo'];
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
                                        step="1" value="50"
                                        style="touch-action: none;">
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

                        <?php endforeach; ?>
                        </fieldset>
                    <?php endforeach; ?>

                    <!-- ╔════════ LOCALIZAR FALLO ══════════╗ -->
                    <fieldset id="falloFieldset">
                        <legend>Localización de daños en equipo</legend>

                        <p class="ayuda">
                            Dibuja con el ratón (o dedo) sobre las zonas averiadas. El botón <em>Borrar</em> limpia todo.
                        </p>

                        <div class="forklift-gallery">
                            <!-- Vista lateral -->
                            <canvas id="img_electrico_1" class="cv-electric"
                                width="300" height="300"
                                data-img="CSS/montacargas/montacargas_electrico_azul1.png"></canvas>

                            <canvas id="img_electrico_2" class="cv-electric"
                                width="300" height="300"
                                data-img="CSS/montacargas/montacargas_electrico_azul2.png"></canvas>

                            <canvas id="img_electrico_3" class="cv-electric"
                                width="300" height="300"
                                data-img="CSS/montacargas/montacargas_electrico_azul3.png"></canvas>

                            <canvas id="img_electrico_4" class="cv-electric"
                                width="300" height="300"
                                data-img="CSS/montacargas/montacargas_electrico_blanco1.png"></canvas>

                            <canvas id="img_electrico_5" class="cv-electric"
                                width="300" height="300"
                                data-img="CSS/montacargas/montacargas_electrico_blanco2.png"></canvas>

                            <canvas id="img_electrico_6" class="cv-electric"
                                width="300" height="300"
                                data-img="CSS/montacargas/montacargas_electrico_blanco3.png"></canvas>

                            <canvas id="img_gas_1" class="cv-gas"
                                width="300" height="300"
                                data-img="CSS/montacargas/montacargas_gas_1.png"></canvas>

                            <canvas id="img_gas_2" class="cv-gas"
                                width="300" height="300"
                                data-img="CSS/montacargas/montacargas_gas_2.png"></canvas>

                            <canvas id="img_gas_3" class="cv-gas"
                                width="300" height="300"
                                data-img="CSS/montacargas/montacargas_gas_3.png"></canvas>

                            <canvas id="img_gas_4" class="cv-gas"
                                width="300" height="300"
                                data-img="CSS/montacargas/montacargas_gas_4.png"></canvas>
                        </div>

                        <!-- aquí guardamos los puntos marcados en formato JSON -->
                        <input type="hidden" name="falloCoords" id="falloCoords">

                        <button type="button" id="clearFallo" class="btn-secundario">Borrar</button>
                    </fieldset>


                    <fieldset> <!--OBSERVACIONES REVISAR-->
                        <legend>Observaciones sobre el funcionamiento del montacargas que no esten incluidas o quieras ampliar para reparacion o mantenimiento</legend>
                        <label>Comentarios:</label>
                        <textarea class="inputComentarios" name="Observaciones_Comentarios" placeholder="No obligatorio"></textarea>


                    </fieldset> <!--OBSERVACIONES REVISAR-->

                    <!-- Signature Card -------------------------------------------->
                    <article class="signature-card">
                        <h3 class="signature-title">Operador que reporta</h3>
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
            </div><!-- /#bloque‑inspeccion -->



            <!-- <div class="signature-pad">
                        <div align="center">
                            <label class="signature-name">
                                <span>Firma:</span></label>
                            <canvas id="firma1"></canvas>
                        </div>

                        <div class="signature-toolbar">
                            <button id="btnLimpiar1" type="button" onclick="clearCanvas('firma1')">
                                Limpiar Firma
                            </button>
                        </div>
                    </div>

                    <input type="hidden" name="firma_Operador_Reporta" id="firma_Operador_Reporta" />-->
            </article>
            <!-- /Signature Card ------------------------------------------->


            <!-- Signature Card -------------------------------------------->
            <!--<article class="signature-card">
                    <h3 class="signature-title">Operador que recibe</h3>

                    <label class="signature-name">
                        <span>Nombre:</span>
                        <input type="text" name="nombre_Operador_Recibe" id="nombre_Operador_Recibe" />
                    </label>

                    <!--<div class="signature-pad">
                        <div align="center">
                            <label class="signature-name">
                                <span>Firma:</span></label>
                            <canvas id="firma2"></canvas>
                        </div>

                        <div class="signature-toolbar">
                            <button id="btnLimpiar2" type="button" onclick="clearCanvas('firma2')">
                                Limpiar Firma
                            </button>
                        </div>
                    </div>

                    <input type="hidden" name="firma_Operador_Recibe" id="firma_Operador_Recibe" />
                </article>-->
            <!-- /Signature Card ------------------------------------------->

            <!-- Signature Card -------------------------------------------->
            <!--<article class="signature-card">
                    <h3 class="signature-title">Coordinador</h3>

                    <label class="signature-name">
                        <span>Nombre:</span>
                        <input type="text" name="coordinador" id="coordinador" />
                    </label>

                    <div class="signature-pad">
                        <div align="center">
                            <label class="signature-name">
                                <span>Firma:</span></label>
                            <canvas id="firma3"></canvas>
                        </div>

                        <div class="signature-toolbar">
                            <button id="btnLimpiar3" type="button" onclick="clearCanvas('firma3')">
                                Limpiar Firma
                            </button>
                        </div>
                    </div>

                    <input type="hidden" name="firma_Coordinador" id="firma_Coordinador" />
                </article>-->
            <!-- /Signature Card ------------------------------------------->

            <!--FIRMAS-->


            <button name="Enviar" class="btn-secundario">Enviar</button>
    </div>
    </form>
    <script src="Script/Script.js"></script>