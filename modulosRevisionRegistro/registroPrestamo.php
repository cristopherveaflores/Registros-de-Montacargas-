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
  SELECT p.*, m.*
  FROM   prestamos p
  JOIN   montacargas m ON m.id = p.montacargas_id
  WHERE  p.id = ?
";
$enc = $link->prepare($sql);
$enc->bind_param('i', $id);
$enc->execute();
$encRes = $enc->get_result()->fetch_assoc();
if (!$encRes) {
    die('Registro no encontrado');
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
            <h2 style="text-align:center;margin-top:.6rem;margin-bottom:2rem">Detalle de registro: Prestamos</h2>

            <!-- —— DATOS GENERALES —— -->
            <h3>Datos generales</h3>
            <table class="styled-table">
                <tr>
                    <th>Fecha</th>
                    <td><?= formatoFecha($encRes['fecha']) ?></td>
                    <th>Montacargas</th>
                    <td><?= $encRes['numero'] ?></td>
                </tr>
                <tr>
                    <th>Marca</th>
                    <td><?= $encRes['marca'] ?></td>
                    <th>Tipo</th>
                    <td><?= $encRes['tipo'] ?></td>
                </tr>
                <tr>
                    <th>Hora inicio</th>
                    <td><?= $encRes['hora_inicio_sistema'] ?? '—' ?></td>
                    <th>Hora final</th> 
                    <td><?= $encRes['hora_final_usuario'] ?? '—' ?></td>
                </tr>
            </table>

            <!-- —— RESPONSABLES —— -->
            <br>
            <h3>Responsables</h3>
            <table class="styled-table">
                <tr>
                    <th>Nombre</th>
                </tr>
                <tr>
                    <td><?= $encRes['nombre'] ?></td>
                </tr>
            </table>

            <!-- —— OBSERVACIONES —— -->
            <?php if (trim($encRes['comentarios'])): ?>
                <br>
                <h3>Observaciones generales</h3>
                <br>
                <p style="background:#fff;padding:1rem;border:1px solid #d1d5db;border-radius:8px">
                    <?= nl2br(htmlspecialchars($encRes['comentarios'])) ?>
                </p>
            <?php else: ?>
                <br>
                <h3>Observaciones generales</h3>
                <br>
                <p style="background:#fff;padding:1rem;border:1px solid #d1d5db;border-radius:8px"> No se registraron observaciones generales.</p>
            <?php endif; ?>
            <br>

            <p style="margin-top:2rem"><a class="btn-volver" href="javascript:history.back()">← volver</a></p>
        </div><!-- /#content -->
</body>

</html>
<?php $link->close(); ?>