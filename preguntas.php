<?php
/* preguntas.php ----------------------------------------------------*/
require_once 'conexion.php';
$link = connectToDatabase();

$sql = "
  SELECT seccion, etiqueta,codigo,tipo, slider_min, slider_max
  FROM   preguntas
  ORDER  BY FIELD(seccion,'Electrico','Gas','Clamp','Cuchillas',
                            'Torre','General','Extinguidor','Otros'),
           id
";
$res = $link->query($sql);

$sections = [];                             //  [ 'Electrico'=> [p1,p2…] , … ]
while ($row = $res->fetch_assoc()){
    $sections[$row['seccion']][] = $row;
}
$res->free();
?>