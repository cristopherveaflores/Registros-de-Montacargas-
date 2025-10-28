<?php
/*------------------------------------------------------------*/
/*  0. conexión                                                */
/*------------------------------------------------------------*/
require_once '../conexion.php';
$link = connectToDatabase();
$link->set_charset('utf8mb4');

/*------------------------------------------------------------*/
/*  1. recoger / validar datos                                */
/*------------------------------------------------------------*/

/* Recibe (quien toma el equipo) */
$fechaRecibe = $_POST['fecha'] ?? date('Y-m-d');      // viene del input oculto
$horaRecibe  = $_POST['Hora']  ?? date('H:i');        // idem
$turnoId     = isset($_POST['turno']) ? (int)$_POST['turno'] : null; // por si luego añades select turno


$num_mc_id = intval($_POST['montacargas']);   //
$operador_nom = trim($_POST['operador_nom'] ?? '');
$operador_id = trim($_POST['operador_id'] ?? '');

/* 
   De momento asumimos que la entrega se hace en el mismo instante.
   Si en el formulario vas a pedir otra fecha/hora, simplemente cámbialas. */
$fechaEntrega = date('Y-m-d');
$horaEntrega  = $_POST['Hora'] ?? date('H:i');

/* Validaciones mínimas (puedes ampliarlas a tu gusto) */
if (!$operador_nom) {
    //  Redirige con un mensaje o imprime error
    die('Faltan nombres de operador / responsable');
}
if (!$turnoId) {
    die('Turno no seleccionado');
}

/*------------------------------------------------------------*/
/*  2. guardar en tabla mantenimiento                          */
/*------------------------------------------------------------*/
$stmt = $link->prepare("
    INSERT INTO mantenimiento
        (montacargas_id, turno_id, operador_id, operador_recibe, fecha_recibe, hora_recibe)
    VALUES (?,?,?,?,?,?)
");

$stmt->bind_param(
    'iiisss',
    $num_mc_id,
    $turnoId,
    $operador_id,
    $operador_nom,
    $fechaRecibe,
    $horaRecibe
);

if (!$stmt->execute()) {
    // Manejo de error muy básico
    die('Error al guardar mantenimiento: ' . $stmt->error);
}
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
    INSERT INTO respuestas_mantenimiento
        (mantenimiento_id,pregunta_id,valor_bool,comentario)
    VALUES (?,?,?,?)
");

foreach ($_POST as $name => $value) {
    if (!isset($preguntas[$name])) continue;                   // no es pregunta

    $p      = $preguntas[$name];               // meta-datos
    $pid    = $p['id'];

    $val_bool   = null;
    $coment     = $_POST[$name.'_Textarea'] ?? null;

    $meta = $preguntas[$name];

    if ($p['tipo'] === 'checkbox') {
        $val_bool = intval($value);
    } 

    $ans->bind_param("iiis",
        $insp_id, $pid, $val_bool, $coment);
    $ans->execute();
}
$ans->close();


$link->close();


/*------------------------------------------------------------*/
/*  3. redirección final                                      */
/*------------------------------------------------------------*/
header('Location: ../main_mantenimiento.php?selector=mantenimiento');
exit;
