<?php
/*------------------------------------------------------------*/
/*  0. conexión                                                */
/*------------------------------------------------------------*/
require_once '../conexion.php';
$link = connectToDatabase();
$link->set_charset('utf8mb4');

/*------------------------------------------------------------*/
/*  1. validar y sanear datos                                 */
/*------------------------------------------------------------*/
$fecha      = $_POST['fecha']      ?? date('Y-m-d');
$hora       = $_POST['Hora']       ?? date('H:i');
$turno_id   = intval($_POST['turno']);                 // value = id de la tabla turnos
$hori_ini   = intval($_POST['horimetro_Inicio'] ?? 0); // Convertir a entero, default 0
$hori_fin   = isset($_POST['horimetro_Fin']) ? intval($_POST['horimetro_Fin']) : null; // Mantener null si no existe
$obs_texto  = $_POST['Observaciones_Comentarios'] ?? null;

$num_mc_id = intval($_POST['num_Montacargas']);   //
$operador_nom = trim($_POST['operador_nom'] ?? '');
$operador_id = trim($_POST['operador_id'] ?? '');


/*------------------------------------------------------------*/
/*  2. buscar o crear montacargas                             */
/*------------------------------------------------------------*/

/* 2.a obtenemos SU tipo y número ------------------------------- */
$stmt = $link->prepare("SELECT numero,tipo FROM montacargas WHERE id=?");
$stmt->bind_param('i', $num_mc_id);
$stmt->execute();
$stmt->bind_result($num_mc, $tipo_mc);
$stmt->fetch();
$stmt->close();

/*------------------------------------------------------------*/
/*  3. encabezado de inspección                               */
/*------------------------------------------------------------*/
$stmt = $link->prepare("
    INSERT INTO inspeccion
        (montacargas_id, turno_id,
         fecha, hora,
         horimetro_inicio, horimetro_fin,
         observaciones,
         operador_reporta,
         operador_id)          
    VALUES (?,?,?,?,?,?,?,?,?)
");

$stmt->bind_param(
    "iissssssi",
    $num_mc_id,
    $turno_id,
    $fecha,
    $hora,
    $hori_ini,
    $hori_fin,
    $obs_texto,
    $operador_nom,
    $operador_id               
);
$stmt->execute();
$insp_id = $stmt->insert_id;
$stmt->close();


/* 4. catálogo de preguntas  --------------------------------- */
$preguntas = [];            //  [ codigo => [id,tipo,seccion] ]
$res = $link->query("SELECT id,codigo,tipo,seccion FROM preguntas");
while ($row = $res->fetch_assoc()) {
    $preguntas[$row['codigo']] = [
        'id'      => $row['id'],
        'tipo'    => $row['tipo'],
        'seccion' => $row['seccion']
    ];
}
$res->free();

/*------------------------------------------------------------*/
/*  5. recorrer $_POST y guardar respuestas                   */
/*------------------------------------------------------------*/
$ans = $link->prepare("
    INSERT INTO respuestas_inspeccion
        (inspeccion_id,pregunta_id,valor_bool,valor_slider,comentario)
    VALUES (?,?,?,?,?)
");

foreach ($_POST as $name => $value) {
    if (!isset($preguntas[$name])) continue;                   // no es pregunta

    $p      = $preguntas[$name];
    $pid    = $p['id'];

    $val_bool   = null;
    $val_slider = null;
    $coment     = $_POST[$name . '_Textarea'] ?? null;

    $meta = $preguntas[$name];

    // si es slider y pertenece a la otra seccion, ignóralo
    if (
        $meta['tipo'] === 'slider' &&
        (($tipo_mc === 'Electrico' && $meta['seccion'] === 'Gas') ||
            ($tipo_mc === 'Gas'       && $meta['seccion'] === 'Electrico'))
    ) {
        continue;
    }

    if ($p['tipo'] === 'checkbox') {
        $val_bool = intval($value);
    } else {                                    // slider
        $val_slider = (int)$value;
    }

    $ans->bind_param(
        "iiiss",
        $insp_id,
        $pid,
        $val_bool,
        $val_slider,
        $coment
    );
    $ans->execute();
}
$ans->close();

/*------------------------------------------------------------*/
/* 7. Guardar localización gráfica de fallos                  */
/*------------------------------------------------------------*/
$canvasFields = [
    'img_electrico_1',   // 
    'img_electrico_2',  // 
    'img_electrico_3',  // 
    'img_electrico_4',  // 
    'img_electrico_5',  // 
    'img_electrico_6',  // 
    'img_gas_1',        // 
    'img_gas_2',        // 
    'img_gas_3',        // 
    'img_gas_4',        // 
];

/* Carpeta destino */
$falloDir = '../imgsLocalizacion/';

$imgIdx = 1;                              // contador de imágenes

foreach ($canvasFields as $postName) {

    if (empty($_POST[$postName])) {        // nada que guardar
        continue;
    }

    /* A. quitar encabezado data:image/png;base64, */
    $pngRaw = base64_decode(
        preg_replace('#^data:image/\w+;base64,#i', '', $_POST[$postName]),
        true
    );

    /* B. validar PNG */
    if ($pngRaw === false || substr($pngRaw, 0, 8) != "\x89PNG\x0D\x0A\x1A\x0A") {
        $imgIdx++;
        continue;
    }

    /* C. nombre →   {id}_inspeccion_localizacionDaniosMontacargas_{n}.png  */
    $fileName = sprintf(
        '%d_inspeccion_localizacionDaniosMontacargas_%d.png',
        $insp_id,
        $imgIdx
    );
    file_put_contents($falloDir . $fileName, $pngRaw);
    $imgIdx++;                                // solo aumenta si se guardó
}

/*------------------------------------------------------------*/
/*  6. firmas (3 roles)                                       */
/*------------------------------------------------------------*/
$firmas = [
    [
        'campo_nombre' => 'nombre_Operador_Reporta',
        'campo_img'   => 'firma_Operador_Reporta',
        'rol'         => 'operador_reporta'
    ],

    [
        'campo_nombre' => 'nombre_Operador_Recibe',
        'campo_img'   => 'firma_Operador_Recibe',
        'rol'         => 'operador_recibe'
    ],

    [
        'campo_nombre' => 'coordinador',
        'campo_img'   => 'firma_Coordinador',
        'rol'         => 'coordinador'
    ],
];

/*------------------------------------------------------------*/
/*  6. firmas – guardar PNG en disco al estilo «subida de archivo» */
/*------------------------------------------------------------*/
$roles = [
    ['post' => 'firma_Operador_Reporta', 'pref' => 'operadorReporta', 'rol' => 'operador_reporta'],
    ['post' => 'firma_Operador_Recibe',  'pref' => 'operadorRecibe',  'rol' => 'operador_recibe'],
    ['post' => 'firma_Coordinador',      'pref' => 'coordinador',     'rol' => 'coordinador'],
];

/* 1) Carpeta destino ─────────────────────────────────────── */
$uploadDir = '../firmasInspeccion/';   // …/firmasInspeccion

/* 2) Recorremos los tres campos                            */
foreach ($roles as $r) {

    /* si el campo viene vacío no hacemos nada */
    if (empty($_POST[$r['post']])) continue;

    /* A. quitar encabezado “data:image/png;base64,” si aparece */
    $base64 = preg_replace('#^data:image/\w+;base64,#i', '', $_POST[$r['post']]);
    $pngRaw = base64_decode($base64, true);

    /* B. Validar que se decodificó bien y realmente es un PNG */
    if ($pngRaw === false) {
        // Con tu mecanismo de alertas:
        // FlashMessage::mensajeInfo("Firma ({$r['pref']}) no es un PNG válido", 'info');
        continue;                                       // saltamos esta firma
    }
    // encabezado PNG:  89 50 4E 47 0D 0A 1A 0A
    if (substr($pngRaw, 0, 8) !== "\x89PNG\x0D\x0A\x1A\x0A") {
        // FlashMessage::mensajeInfo("Firma ({$r['pref']}) no es un PNG válido", 'info');
        continue;
    }

    /* C. Construir nombre: operadorReporta_123.png */
    $fileName = sprintf('%s_%d.png', $r['pref'], $insp_id);
    $destPath = $uploadDir . $fileName;

    /* D. Guardar — si falla copiamos el mensaje del ejemplo */
    if (file_put_contents($destPath, $pngRaw) === false) {
        // FlashMessage::mensajeInfo("No se pudo guardar {$fileName}", 'info');
        continue;
    }

    /* E. (Opcional)  — registrar en una tabla, igual que tu PDF — */
    /*
    $bd_table  = 'firmas_archivo';
    $campos = [
        ['inspeccion_id', $insp_id ],
        ['rol'          , $r['rol']],
        ['archivo_png'  , $fileName],
    ];
    $obj = new AddUsuario;
    $obj->setValues($campos, $bd_name, $bd_table);
    $obj->UpdBD($link);
    unset($obj);
    */
}


/*------------------------------------------------------------*/
/*  7. Fin                                                    */
/*------------------------------------------------------------*/
$link->close();
header("Location: ../main_operador.php?selector=todos_registros");
exit;
