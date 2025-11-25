<?php
///////////////////////////////////////////////////////////////////////////////////////////////////////////
//
//   Funciones Mantenimiento
//
//   DANIEL GOMEZ MORALES
//
///////////////////////////////////////////////////////////////////////////////////////////////////////////

require_once("conexion.php");
$link = connectToDatabase();

/*$link = new mysqli($localname, $bduser, $passwordbd2, $bd_name_funciones);
if ($link->connect_error) {
	die("Connection failed: " . $link->connect_error);
}*/

//////////////////////////////////////////////////////////////////////////////////////////
function showtextintags($text)
{
$text = preg_replace("/(\<script)(.*?)(script>)/si", "dada", "$text");
$text = strip_tags($text);
$text = str_replace("<!--", "&lt;!--", $text);
$text = preg_replace("/(\<)(.*?)(--\>)/mi", "".nl2br("\\2")."", $text);
return $text;
}
//////////////////////////////////////////////////////////////////////////////////////////

function js_alert($msg) {
// Create a JavaScript alert using $msg
echo (
"\n<SCRIPT LANGUAGE='JavaScript'>\n" .
" <!-- \n" .
" alert (\"$msg\");\n" .
" // --> \n" .
"</SCRIPT>\n"
);
}
//////////////////////////////////////////////////////////////////////////////////////////

function revisa_horas($link,$time,$today,$shift){
	$vector_dias[0]					=	"LUNES";
	$row_shifts						=	buscasql_exp("qc_shift_setup","*","clave",$shift);
	
	$temp_compara							=	compara_horas($time,"06:00:00");
	 if($temp_compara == -1){
			$today_num						= 	date("w",strtotime("yesterday"));
	 }else{
			$today_num						= 	date("w",strtotime("now"));
	 }

	
	echo "<br><br>today: ".$today_num."<br><br>";
	
	
	
	if($today_num==0){
	//Si es domingo
		$sql_dormingo				=	"SELECT * FROM  qc_shift_setup
										 WHERE dia0='YES' AND (entrada<='".$time."' OR salida>='".$time."')
										 ORDER BY entrada DESC";
		$result_week				= 	mysqli_query($link, $sql_dormingo) or die ("Invalid query insert_maestro_sc".$sql_dormingo);
		$row_week 					= 	mysqli_fetch_assoc($result_week);
		$shift						=   $row_week['clave'];
		$vector_tmp[0]				=	$shift;
		$vector_tmp[1]				=   $row_week['entrada'];
										 
	
	}else if($today_num==1){
		$sql_dormingo				=	"SELECT * FROM  qc_shift_setup
										 WHERE dia1='YES' AND (entrada<='".$time."' OR salida>='".$time."') AND showme='YES'
										 ORDER BY entrada DESC";
		$result_week				= 	mysqli_query($link, $sql_dormingo) or die ("Invalid query function_hirsh:revisa horas".$sql_dormingo);
		$row_week 					= 	mysqli_fetch_assoc($result_week);
		$shift						=   $row_week['clave'];
		$vector_tmp[0]				=	$shift;
		$vector_tmp[1]				=   $row_week['entrada'];

	}else if($today_num==2){
		$sql_dormingo				=	"SELECT * FROM  qc_shift_setup
										 WHERE dia2='YES' AND (entrada<='".$time."' OR salida>='".$time."') AND showme='YES'
										 ORDER BY entrada DESC";
		$result_week				= 	mysqli_query($link, $sql_dormingo) or die ("Invalid query function_hirsh:revisa horas".$sql_dormingo);
		$row_week 					= 	mysqli_fetch_assoc($result_week);
		echo $sql_dormingo;
		$shift						=   $row_week['clave'];
		$vector_tmp[0]				=	$shift;
		$vector_tmp[1]				=   $row_week['entrada'];


	}else if($today_num==3){
		$sql_dormingo				=	"SELECT * FROM  qc_shift_setup
										 WHERE dia3='YES' AND (entrada<='".$time."' OR salida>='".$time."') AND showme='YES'
										 ORDER BY entrada DESC";
		$result_week				= 	mysqli_query($link, $sql_dormingo) or die ("Invalid query function_hirsh:revisa horas".$sql_dormingo);
		$row_week 					= 	mysqli_fetch_assoc($result_week);
		$shift						=   $row_week['clave'];
		$vector_tmp[0]				=	$shift;
		$vector_tmp[1]				=   $row_week['entrada'];

	
	}else if($today_num==4){
		$sql_dormingo				=	"SELECT * FROM  qc_shift_setup
										 WHERE dia4='YES' AND (entrada<='".$time."' OR salida>='".$time."') AND showme='YES'
										 ORDER BY entrada DESC";
		$result_week				= 	mysqli_query($link, $sql_dormingo) or die ("Invalid query function_hirsh:revisa horas".$sql_dormingo);
		$row_week 					= 	mysqli_fetch_assoc($result_week);
		$shift						=   $row_week['clave'];
		$vector_tmp[0]				=	$shift;
		$vector_tmp[1]				=   $row_week['entrada'];

	}else if($today_num==5){
		$sql_dormingo				=	"SELECT * FROM  qc_shift_setup
										 WHERE dia5='YES' AND (entrada<='".$time."' OR salida>='".$time."') AND showme='YES'
										 ORDER BY entrada DESC";
		$result_week				= 	mysqli_query($link, $sql_dormingo) or die ("Invalid query function_hirsh:revisa horas".$sql_dormingo);
		$row_week 					= 	mysqli_fetch_assoc($result_week);
		$shift						=   $row_week['clave'];
		$vector_tmp[0]				=	$shift;
		$vector_tmp[1]				=   $row_week['entrada'];

	
	}else if($today_num==6){
		$sql_dormingo				=	"SELECT * FROM  qc_shift_setup
										 WHERE dia6='YES' AND (entrada<='".$time."' OR salida>='".$time."') AND showme='YES'
										 ORDER BY entrada DESC";
		$result_week				= 	mysqli_query($link, $sql_dormingo) or die ("Invalid query function_hirsh:revisa horas".$sql_dormingo);
		$row_week 					= 	mysqli_fetch_assoc($result_week);
		$shift						=   $row_week['clave'];
		$vector_tmp[0]				=	$shift;
		$vector_tmp[1]				=   $row_week['entrada'];

	
	}
	
	//	echo "<br><br>";
	//	print_r($vector_tmp);


	return($vector_tmp);
}
//////////////////////////////////////////////////////////////////////////////////////////

function hour_compare($hour1,$hour2){
// 00:00:00
$flag_diferencia	=	0;
// echo $hour1;
 //echo "<br>";
 // echo $hour2;

$hours_diff = strtotime($hour1)-strtotime($hour2); 

//echo $hours_diff;


	if($hours_diff < 0){
		$flag_diferencia	=	-1;
		// hora1 es menor
	}
	else if ($hours_diff == 0)
	{
		$flag_diferencia	=	0;
		// hora1 es menor
	}
	else
	{
		$flag_diferencia	=	1;
		// hora1 es menor

	}



 return($flag_diferencia);
}
//////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
///
//	ACCION
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function actividades($link, $id_actividad){

	$sql_actividades	=	"SELECT * 
							 FROM act_index
							 WHERE id_actividad='".$id_actividad."' ";
	$result_iact		=  	mysqli_query($link, $sql_actividades) or die ("Invalid query usuarios".$sql_actividades);
	
	$text				= "";
	$i					= 0;
	

	while ($row_actividades = mysqli_fetch_assoc($result_iact)){
		$row_text	=	buscasql_exp("acciones_act","*","id",$row_actividades['id_status']);
		if($i>=1){
			$text		= $text." / ";
		}
			$text		= $text.$row_text['abrevia'];
		$i++;
	}



	return($text);
}
//////////////////////////////////////////////////////////////////////////////////////////

function cabinet_name($id_model){

	$row_cabinet				=  buscasql_exp("qc_cabinet_models","*","id",$id_model);
	$row_ccolor					=  buscasql_exp("cabinet_color","*","id",$row_cabinet['color']);
	$name						=  $row_cabinet['depth']."\" ".$row_cabinet['draws']." Dr File";
	$temp_w						=	strtolower($row_cabinet['width']);
	$temp_c						=	strtolower($row_ccolor['color']);
	$name						=  $name.", ".ucfirst ($temp_w).", ".ucfirst ($temp_c);
	return($name);
}
//////////////////////////////////////////////////////////////////////////////////////////

	function compareDates($date1,$date2) {
		$date1_array 		= 	explode("-",$date1);
		$date2_array 		= 	explode("-",$date2);
		$timestamp1			=	mktime(0,0,0,$date1_array[1],$date1_array[2],$date1_array[0]);
		$timestamp2 		=	mktime(0,0,0,$date2_array[1],$date2_array[2],$date2_array[0]);
		$temp				=   -1;
		
		if ($timestamp1<$timestamp2) {
			$temp			=  1;
			//print "The second date is earlier than the first.";
		} else if ($timestamp1>$timestamp2) {
			$temp			=  2;
			//print "The first date is earlier than the second.";
		} else {
			$temp			=  0;

		}

		return($temp);
	}
//////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
//  Funcion para ver reportes pendientes
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

function checkup_user($id_user) 
{
	$disable	= 0;
	$row_user	=	buscasql_exp("usuarios","status","id_user",$id_user);
	if(strcmp($row_user['status'],"ACTIVO")!=0){
		$disable	= 1;
	}
	
return($disable);
}
//////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
//  Funcion Array
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

function sqltec_to_array($link, $id_user) 
{

$sql_maquinas	= "	SELECT * 
					FROM tecnicos
					WHERE id_tecnico='".$id_user."' ";

$result_maquinas2	=  mysqli_query($link, $sql_maquinas) or die ("Invalid query usuarios".$sql_maquinas);
$j=0;
$array_maquinas = [];

while ($row = mysqli_fetch_assoc($result_maquinas2))
{ 
		
	$array_maquinas[$j]	=	$row['id_maquina'];
	$j++;
}


return($array_maquinas);
}

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
//  Funcion para ver reportes pendientes
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

function valida_tecnico_($link, $id_user) 
{

$sql_maquinas	= "SELECT * 
					FROM tecnicos
					WHERE id_tecnico='".$id_user."' ";

$result_maquinas2	=  mysqli_query($link, $sql_maquinas) or die ("Invalid query usuarios".$sql_maquinas);
$num_rows 			= mysqli_num_rows($result_maquinas2);
$j=0;

return($num_rows);
}

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
//  Funcion para ver reportes pendientes
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

function reportes_pendientes($link, $id_user,$id_periodo,$semana,$anio) 
{

	//echo "0";
	
  $temp_string	= "";

$sql_maquinas	= "SELECT * 
					FROM tecnicos
					WHERE id_tecnico='".$id_user."' ";

$result_maquinas	=  mysqli_query($link, $sql_maquinas) or die ("Invalid query usuarios".$sql_maquinas);
$result_maquinas2	=  mysqli_query($link, $sql_maquinas) or die ("Invalid query usuarios".$sql_maquinas);
$num_rows 			= mysqli_num_rows($result_maquinas2);
$j=0;

while ($row_maquinas = mysqli_fetch_assoc($result_maquinas))
{
$j++;

  $temp_string	= $temp_string."id_maquina='".$row_maquinas['id_maquina']."'";
  if($j< $num_rows){
  	$temp_string	= $temp_string." OR ";
  }

}

$sql_orden_mantto =			
"SELECT *

FROM
    control_ordenm

WHERE
     (semana='".$semana."' AND anio='".$anio."')   
	AND (".$temp_string.")
	AND id_periodo='".$id_periodo."'	
ORDER BY id_periodo ASC";

$_SESSION['usr_permisos'][101]=$sql_orden_mantto;

return($sql_orden_mantto);

}
//////////////////////////////////////////////////////////////////////////////////////////

function reportes_pendientes2($link, $id_user, $id_periodoOrArray, $semana, $anio, $id_area) 
{
    // 1. Recolectamos todas las máquinas asignadas al técnico
    $sql_maquinas = "
        SELECT id_maquina
        FROM tecnicos
        WHERE id_tecnico = '".$id_user."'
    ";
    $result_maquinas = mysqli_query($link, $sql_maquinas) 
        or die("Invalid query en técnicos: " . $sql_maquinas);

    // 2. Construimos la condición (m.id='x' OR m.id='y' ...)
    $temp_string = "";
    $num_rows = mysqli_num_rows($result_maquinas);
    $j = 0;
    while ($row_maquina = mysqli_fetch_assoc($result_maquinas)) {
        $j++;
        $temp_string .= " m.id='".$row_maquina['id_maquina']."' ";
        if ($j < $num_rows) {
            $temp_string .= " OR ";
        }
    }

    if ($temp_string == "") {
        $temp_string = "1=0"; // Para no retornar nada
    }

    // 3. Construimos la parte del WHERE para id_periodo
    $wherePeriodo = "";
    if (is_array($id_periodoOrArray)) {
        // Caso “mensualUnico”: array(3,6,7,8)
        $lista = implode(",", $id_periodoOrArray);
        $wherePeriodo = " c.id_periodo IN ($lista) ";
    } else {
        // Caso normal: un entero
        $wherePeriodo = " c.id_periodo = '".$id_periodoOrArray."' ";
    }

    // 4. Construimos la consulta
    $sql_orden_mantto = "
      SELECT 
        c.*,
        a.id       AS area_id,
        a.nombre   AS area_nombre,
        m.id       AS maquina_id,
		m.nombre       AS nombre_maquina,
        r.nombre   AS reporte_nombre,
		am.nombre_ayuda   AS pdf_maquina
      FROM control_ordenm c
      JOIN reportes_main r        ON c.id_reporte = r.id_reporte
      JOIN estaciones_maquinas e  ON r.id_estacion = e.id
      JOIN maquinas m             ON e.id_maquina = m.id
      JOIN areas a                ON m.id_area    = a.id
	  LEFT JOIN ayuda_tec_maquinas      am ON am.id_maquina = m.id 
      WHERE c.semana   = '".$semana."'
        AND c.anio     = '".$anio."'
        AND $wherePeriodo
        AND c.id_area  = '".$id_area."'
        AND (".$temp_string.")
      ORDER BY r.nombre, c.dia_diario ASC
    ";

    return $sql_orden_mantto;
}
//////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
//  Revisa Reporte y semana
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

function actividades_hechas_usuario($link, $id_user,$semana,$anio){

	$sql_actividades		= "SELECT id
								FROM actividades_omantto
								WHERE (semana='".$semana."' AND anio='".$anio."') AND 
									   id_tecnico='".$id_user."' ";
	
	$result_actividades		=	mysqli_query($link, $sql_actividades) or die ("Invalid query usuarios".$sql_actividades);
	$num_rows 				=	mysqli_num_rows($result_actividades);

	return($num_rows);
}

//////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
//  Revisa Reporte y semana
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
function actividades_xhacer_area($link,$id_area,$semana,$anio) 
{

$sql_orden_mantto = "	
	SELECT
    	r.*
	FROM
    	control_ordenm c,
    	reportes_main r,
    	estaciones_maquinas e,
    	maquinas m
	WHERE
    	(c.id_reporte = r.id_reporte AND c.semana = '".$semana."' AND c.anio = '".$anio."')
    	AND r.id_estacion = e.id
    	AND e.id_maquina = m.id
    	AND m.id_area = '".$id_area."'
	ORDER BY c.id_periodo ASC";

$result_reporte 	= 	mysqli_query($link, $sql_orden_mantto) or die ("Invalid query permisos_opciones".$sql_orden_mantto);
$total				=	0;

while ($row_ocmaster = mysqli_fetch_assoc($result_reporte)){

	 $array_datos	= datos_orden($link, $row_ocmaster['id_reporte']);
	 
	 if($row_ocmaster['id_periodo']==1){
	 	 $total	= $total + ($array_datos[1] * 7);
	 }else{
	 	 $total	= $total + $array_datos[1];
	 
	 }
}

return($total);

}
//////////////////////////////////////////////////////////////////////////////////////////

function actividades_xhacer($link, $id_user,$semana,$anio) 
{
  $temp_string	= "";

$sql_maquinas	= "
				SELECT
					id_maquina 
				FROM
					tecnicos
				WHERE
					id_tecnico='".$id_user."' ";

$result_maquinas	=  mysqli_query($link, $sql_maquinas) or die ("Invalid query usuarios".$sql_maquinas);
$result_maquinas2	=  mysqli_query($link, $sql_maquinas) or die ("Invalid query usuarios".$sql_maquinas);
$num_rows 			= mysqli_num_rows($result_maquinas2);
$j=0;


while ($row_maquinas = mysqli_fetch_assoc($result_maquinas))
{
$j++;

  $temp_string	= $temp_string."m.id='".$row_maquinas['id_maquina']."'";
  if($j< $num_rows){
  	$temp_string	= $temp_string." OR ";
  }

}

if(strlen($temp_string)<=3){
	$total			=	0;
	
}
else
{

$sql_orden_mantto =			
"SELECT
    r.id_reporte

FROM
    control_ordenm c,
    reportes_main r,
    estaciones_maquinas e,
    maquinas m

WHERE
    (c.id_reporte=r.id_reporte  AND c.semana='".$semana."' AND c.anio='".$anio."')   
	AND r.id_estacion=e.id
	AND e.id_maquina=m.id 
	AND (".$temp_string.")
ORDER BY c.id_periodo ASC";

$result_reporte 	= 	mysqli_query($link, $sql_orden_mantto) or die ("Invalid query permisos_opciones".$sql_orden_mantto);
$total				=	0;

while ($row_ocmaster = mysqli_fetch_assoc($result_reporte)){
	 $actividades	=	actividades_x_reporte($link, $row_ocmaster['id_reporte']);
	 $total			= 	$total + $actividades;	

}
}

return($total);

}
//////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
///
//	ACTIVIDADES POR REPORTE
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function actividades_x_reporte($link, $id_reporte){
	$num_rows			=	0;
	$sql_actividades	=	"SELECT id 
							 	FROM actividades_reportes
								WHERE id_reporte = '".$id_reporte."' AND (tipo_actividad = 'ACCION' AND status='ACTIVO')";
	$result_actividades	=  	mysqli_query($link, $sql_actividades) or die ("Invalid query usuarios".$sql_actividades);
	$num_rows 			= 	mysqli_num_rows($result_actividades);
	$row_reporte		=	 buscasql_exp("reportes_main","id_periodo","id_reporte",$id_reporte);

	if($row_reporte['id_periodo'] == 1){
		$num_rows		= $num_rows * 7;
	}

	return($num_rows);
}
//////////////////////////////////////////////////////////////////////////////////////////

function actividades_x_reporte_completadas($link, $id_reporte,$semana,$anio){
	$num_rows			=	0;
	$sql_actividades	=	"SELECT id 
							 	FROM control_ordenm
								WHERE id_reporte = '".$id_reporte."' AND semana =  '".$semana."' AND semana =  '".$anio."'AND completo = 'SI'";
	$result_actividades	=  	mysqli_query($link, $sql_actividades) or die ("Invalid query usuarios".$sql_actividades);
	$num_rows 			= 	mysqli_num_rows($result_actividades);
	$row_reporte		=	 buscasql_exp("reportes_main","id_periodo","id_reporte",$id_reporte);

	if($row_reporte['id_periodo'] == 1){
		$num_rows		= $num_rows * 7;
	}

	return($num_rows);
}

//////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
//  Vector de Actividades    ////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

//	 $vector_posicion	=	vector_actividades($id_reporte,id_ocm,$FECHA_ACTUAL,$SEMANA_ACTUAL);

function vector_actividades($link, $id_reporte,$id_ocm,$FECHA_ACTUAL,$SEMANA_ACTUAL){

		$sql_actividades_rep		=  "SELECT * FROM actividades_reportes
										WHERE (status='ACTIVO' AND id_reporte='".$id_reporte."') AND tipo_actividad='ACCION'";	 
		$result_actividades			=  mysqli_query($link, $sql_actividades_rep) or die ("Invalid query usuarios".$sql_actividades_rep);
		$i=0;
		$row_reportes	= 	buscasql_exp("reportes_main","*","id_reporte",$id_reporte);
		$id_periodo		=	$row_reportes['id_periodo'];
		
		$fecha_anterior		=	suma_dias($FECHA_ACTUAL,-1);
		$vector_semana		=	valida_fecha_anterior($fecha_anterior);
		$SEMANA_ANTERIOR	=	$vector_semana[0];
		$vector_posicion	=  array();
		
		while ($row_actividades = mysqli_fetch_assoc($result_actividades)){
			
		 if($id_periodo ==	1){
			 //Revisar la hora si es menor de las 6:30 AM entonces sigue con el dia anterior
			 // hour_compare($hour1,$hour2)
			 	$hour_now	=	date("H:i:s");
			 	$hour_salida	= "00:00:00";
			 	$flag	=	hour_compare($hour_salida, $hour_now);
			 	
			 	//echo $hour_now;
			 
			 	if($flag >= 0){
			  	  	$fecha_hoy	= suma_dias($FECHA_ACTUAL,-1);
					$dia_semana	=	date("w",strtotime($fecha_hoy));
			 		$row_ocactividades	=  buscasql_exp("actividades_omantto","*","id_actividad",$row_actividades['id'],"id_orden",$id_ocm,"dia_orden",$dia_semana,"semana",$SEMANA_ACTUAL);	  

			 	}else{
			 		$row_ocactividades	=  buscasql_exp("actividades_omantto","*","id_actividad",$row_actividades['id'],"id_orden",$id_ocm,"fecha_completado",$FECHA_ACTUAL);	  
				}
				
			}else{
					//$fecha_hoy		= suma_dias($fecha_hoy,-1);
					$dia_semana		=	date("w",strtotime($FECHA_ACTUAL));
				 	$hour_now	=	date("H:i:s");
				 	$hour_salida	= "06:30:00";
				 	$flag	=	hour_compare($hour_salida, $hour_now);

					if($dia_semana ==0 & $flag >= 0){
						$fecha_hoy		= suma_dias($FECHA_ACTUAL,-1);
			 			$row_ocactividades	=  buscasql_exp("actividades_omantto","*","id_actividad",$row_actividades['id'],"id_orden",$id_ocm,"semana",$SEMANA_ANTERIOR);	  					
					}else{
						$row_ocactividades	=  buscasql_exp("actividades_omantto","*","id_actividad",$row_actividades['id'],"id_orden",$id_ocm);	  
					}
			}

			if($row_ocactividades == 0){
			$i++;
			$vector_posicion[$i] =  $row_actividades['id'];
			}
		
		}
	return($vector_posicion);
}

//////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
// Ultima Actividad x tecncio
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

function ultima_actividad($link, $id_tecnico){

		$sql_actividades_rep		=  "SELECT * FROM actividades_omantto
										WHERE  id_tecnico='".$id_tecnico."'
										ORDER BY id DESC";	 
		$result_actividades			=  mysqli_query($link, $sql_actividades_rep) or die ("Invalid query usuarios".$sql_actividades_rep);

		$row_actividades = mysqli_fetch_assoc($result_actividades);
		
		
		
		return($row_actividades);
}

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
// Ultima Actividad x tecncio
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

function areas_porcentaje_cumplimiento($SEMANA_ACTUAL,$id_depto,$anio,$link){

	$sql_areas 		=	"SELECT id 
						 FROM areas
						 WHERE id_depto='".$id_depto."'";
	$result_areas	=  mysqli_query($link, $sql_areas) or die ("Invalid query usuarios".$sql_areas);
			$i					=	0;

	while ($row_areas = mysqli_fetch_assoc($result_areas)){
		
		$sql_orden_mantto =			
			"SELECT
    			c.id, c.id_reporte
			
			FROM
    			control_ordenm c,
    			reportes_main r,
    			estaciones_maquinas e,
    			maquinas m,
    			areas a
			WHERE
    			(c.id_reporte=r.id_reporte  AND c.semana='".$SEMANA_ACTUAL."' AND c.anio='".$anio."') 
			  	AND r.id_estacion=e.id   
				AND e.id_maquina=m.id 
				AND m.id_area=a.id 
				AND a.id='".$row_areas['id']."'
			ORDER BY c.id_periodo ASC";
			
		$result_orden	=  mysqli_query($link, $sql_orden_mantto) or die ("Invalid query usuarios".$sql_orden_mantto);
	
		$act_area			= 	0;
		$act_area_comp		=	0;

		while ($row_orden_mantto = mysqli_fetch_assoc($result_orden)){
			
			 $actividades	=	actividades_x_reporte($link, $row_orden_mantto['id_reporte']);
			
			$array_datos	= 	datos_orden($link, $row_orden_mantto['id']);
			$num_completo	= 	$array_datos[0];
			$act_area		=	$act_area + $actividades;
			$act_area_comp	=	$act_area_comp + $num_completo;		
		}	
		
			if($act_area_comp ==0){
				$porcentaje	= 0;
			}else{
				$porcentaje		= $act_area_comp/$act_area;
			}
			  $porcentaje		=   $porcentaje * 100;
			  $porcentaje		=	number_format($porcentaje,2);
			  $vector[$row_areas['id']][0]		=  $porcentaje;
	}

	return($vector);
}

//////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
//  Revisa Reporte y semana
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
function areas_actividades_realizadas($link, $SEMANA_ACTUAL,$id_depto,$anio){

	$sql_areas 		=	"SELECT id 
						 FROM areas
						 WHERE id_depto='".$id_depto."' AND status='ACTIVO'";
	$result_areas	=  mysqli_query($link, $sql_areas) or die ("Invalid query usuarios".$sql_areas);
			$i					=	0;

	while ($row_areas = mysqli_fetch_assoc($result_areas)){
		
		$sql_orden_mantto =			
			"SELECT
    			c.id, c.id_reporte
			
			FROM
    			control_ordenm c,
    			reportes_main r,
    			estaciones_maquinas e,
    			maquinas m,
    			areas a
			
			WHERE
    			(c.id_reporte=r.id_reporte  AND c.semana='".$SEMANA_ACTUAL."' AND c.anio='".$anio."') 
			  	AND r.id_estacion=e.id   
				AND e.id_maquina=m.id 
				AND m.id_area=a.id 
				AND a.id='".$row_areas['id']."'
				AND a.status='ACTIVO'
				";
			
			//echo $sql_orden_mantto;
			
		$result_orden	=  mysqli_query($link, $sql_orden_mantto) or die ("Invalid query usuarios".$sql_orden_mantto);
	
		$act_area_comp		=	0;

		while ($row_orden_mantto = mysqli_fetch_assoc($result_orden)){
			
			
			$array_datos	= 	actividades_x_orden($link, $row_orden_mantto['id']);
			//$act_area_comp	=	$act_area_comp + $array_datos[0];		
			$act_area_comp	=	$act_area_comp + $array_datos;	
		}	
		
		
			  $vector[$row_areas['id']][0]		=  $act_area_comp;
	}

	return($vector);
}
//////////////////////////////////////////////////////////////////////////////////////////

function areas_activiades_semana($link, $SEMANA_ACTUAL, $id_depto, $anio) {
    $vector = [];

    $sql_areas = "SELECT id, nombre FROM areas WHERE id_depto='" . $id_depto . "' AND status='ACTIVO'";
    $result_areas = mysqli_query($link, $sql_areas) or die("Invalid query usuarios" . $sql_areas);

    while ($row_areas = mysqli_fetch_assoc($result_areas)) {
        $sql_orden_mantto = "
            SELECT c.id, c.id_reporte
            FROM control_ordenm c, reportes_main r, estaciones_maquinas e, maquinas m, areas a
            WHERE (c.id_reporte=r.id_reporte  AND c.semana='" . $SEMANA_ACTUAL . "' AND c.anio='" . $anio . "') 
                AND r.id_estacion=e.id   
                AND e.id_maquina=m.id 
                AND m.id_area=a.id 
                AND a.id='" . $row_areas['id'] . "'
				AND a.status='ACTIVO'
            ORDER BY c.id_periodo ASC";

        $result_orden = mysqli_query($link, $sql_orden_mantto) or die("Invalid query usuarios" . $sql_orden_mantto);

        $act_area = 0;

        while ($row_orden_mantto = mysqli_fetch_assoc($result_orden)) {
            $actividades = actividades_x_reporte($link, $row_orden_mantto['id_reporte']);
            $act_area += $actividades;
        }

        $vector[$row_areas['id']][0] = $act_area;
    }

    return $vector;
}

//////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
//  Revisa Reporte y semana
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

function resolucion_pantalla($string_resolucion){

$vector_pieces = explode("x", $string_resolucion);


return ($vector_pieces);

}
//////////////////////////////////////////////////////////////////////////////////////////

function valida_ordenes($link, $id_maquina){

$sql_valida = 'SELECT
    c.*

FROM
    control_ordenm c,
    reportes_main r,
    estaciones_maquinas e,
    maquinas m

WHERE
    (c.id_reporte=r.id_reporte )   
	AND r.id_estacion=e.id
	AND e.id_maquina=m.id 
              AND e.id_maquina ='.$id_maquina.'
 
ORDER BY c.id_periodo ASC';


	    $result_valida 			= 	mysqli_query($link, $sql_valida) or die ("Invalid query Busqueda");
	    $cont_renglones			=	mysqli_num_rows ($result_valida);


	return($cont_renglones);
}
//////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
//  Revisa Reporte y semana
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

function valida_estaciones($link, $id_estacion){

$sql_valida = 'SELECT
    c.*

FROM
    control_ordenm c,
    reportes_main r,
    estaciones_maquinas e
  
WHERE
    (c.id_reporte=r.id_reporte )   
	AND r.id_estacion=e.id
    AND e.id_maquina ='.$id_estacion.'
 
	';

	    $result_valida 			= 	mysqli_query($link, $sql_valida) or die ("Invalid query Busqueda");
	    $cont_renglones			=	mysqli_num_rows ($result_valida);


	return($cont_renglones);
}
//////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
//  Revisa Reporte y semana
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

function formato_numeros($var_numerica)
{

$str_longitud		= strlen($var_numerica);
$var_ciclos			= 6 - $str_longitud;

$temp				=$var_numerica;

for($i=0; $i<$var_ciclos; $i++)
{
	$temp			= "0".$temp;


}

return($temp);
}
//////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
//  Revisa Reporte y semana
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

/*function timestamp_date($timestamp)
{

$array_date = str_split($timestamp, 2);
$anio		= $array_date[0].$array_date[1];
$mes		= $array_date[2];
$dia		= $array_date[3];

$fecha		= $anio."-".$mes."-".$dia;
	
	$obj = new Fechas_formato;
	$obj->setValues($fecha,"/",2);
	return($obj->getFecha());

}*/

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
//  Revisa proceso de orden
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

function datos_orden($link, $id_ocmaster) {
    $stmt = $link->prepare("SELECT COUNT(*) AS total FROM actividades_reportes WHERE id_reporte = ?");
    $stmt->bind_param("i", $id_ocmaster);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    return $row['total'] ?? 0;
}
//////////////////////////////////////////////////////////////////////////////////////////

function datos_orden_completas($link, $id_reporte, $semana, $anio) {
    $sql = "SELECT COUNT(*) AS total FROM actividades_omantto WHERE id_actividad IN 
           (SELECT id FROM actividades_reportes WHERE id_reporte = ?)";
    
    if ($semana !== null && $anio !== null) {
        $sql .= " AND semana = ? AND anio = ?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("iss", $id_reporte, $semana, $anio);
    } else {
        $stmt = $link->prepare($sql);
        $stmt->bind_param("i", $id_reporte);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    return $row['total'] ?? 0;
}
//////////////////////////////////////////////////////////////////////////////////////////

function actividades_x_orden($link,$id_ocmaster)
{

	$sql_actividades_rep	=  "SELECT id FROM actividades_omantto
								WHERE  id_orden='".$id_ocmaster."' ";	 
	$result_actividades		= 	mysqli_query($link, $sql_actividades_rep) or die ("Invalid query usuarios".$sql_actividades_rep);
	$num_rows 				= 	mysqli_num_rows($result_actividades);


	return($num_rows);
}
//////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
//  Revisa Reporte y semana
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

function revisa_orden_mantto($id_reporte, $semana,$anio)
{
	$Hay_reportes	= false;
	$row_control =	buscasql_exp("control_ordenm","*","id_reporte",$id_reporte,"semana",$semana,"anio",$anio);

		if($row_control !=0) // No hay registros del reporte
		{
			if($row_control['semana']==$semana){
				$Hay_reportes	= true;
			}
		}

	return($Hay_reportes);
}
//////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
//  Muestra Version en programa
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

function busca_maquina_id($id_ocm){
	$row_ocm		= buscasql_exp("control_ordenm","*","id",$id_ocm);
	$row_reporte	= buscasql_exp("reportes_main","*","id_reporte",$row_ocm['id_reporte']);
	$row_estacion	= buscasql_exp("estaciones_maquinas","*","id",$row_reporte['id_estacion']);

	return($row_estacion['id_maquina']);
}
//////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
//  Muestra Version en programa
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
//////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
// Muestra espacios en Blanco
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

function espacios_blanco($cantidad){
	for($i=0; $i<$cantidad; $i++){
 		echo "&nbsp;";
	}
}
//////////////////////////////////////////////////////////////////////////////////////////

class AddUsuario{
	  var $bd_name;
	  var $bd_table;
	  var $datos=array();
	  var $id_user;	
	  var $sql_string;
	  var $tipo_mov;
	  var $id_usr;
	  var $bd_mov;
	  var $bd_mtable;

//////////////////////////////////////////////////////////////////////////////////////////
function setValues($vector_datos,$bd_name,$bd_table){
 	$this->bd_name=trim($bd_name);
	$this->datos=$vector_datos;
 	$this->bd_table=$bd_table;
 }
//////////////////////////////////////////////////////////////////////////////////////////

function setValues2($vector_datos,$bd_name,$bd_table,$id_user,$tipo_mov,$bd_mov,$bd_mtable){
 	$this->bd_name=trim($bd_name);
	$this->datos=$vector_datos;
 	$this->bd_table=$bd_table;
	$this->id_usr=$id_user;
	$this->tipo_mov=$tipo_mov;
	$this->bd_mov=$bd_mov;
	$this->bd_mtable=$bd_mtable;
	
 }
//////////////////////////////////////////////////////////////////////////////////////////

function bd_record($link){
    $sql		= "INSERT INTO ".$this->bd_table."(";
	$sql_temp	= "VALUES(";
	$numero_datos		=	count($this->datos);
	
	for($i=0; $i<$numero_datos; $i++){
		for($j=0; $j<=1; $j++){
			$is_null			=   0;
		  if($j==0){
		    $sql	= $sql.$this->datos[$i][$j];
			 if($i<$numero_datos-1){
			   $sql  =$sql.",";
			 }else{
			   $sql  =$sql.") ";			 
			 }
		  }else{
		//          echo "<br>vec ",$i." -j ".$j." - ".$this->datos[$i][$j];
		if (isset($this->datos[$i][$j]) && $this->datos[$i][$j] !== null && strcmp($this->datos[$i][$j], "null") == 0) {

		  		$sql_temp= $sql_temp.$this->datos[$i][$j];
				$is_null=1;
			}else{
			 $sql_temp= $sql_temp."'".$this->datos[$i][$j];
			} 
			 if($i<$numero_datos-1){
			  if($is_null ==1){
			  	 $sql_temp  =  $sql_temp.",";
			  }else{
			    $sql_temp  =  $sql_temp."',";
			  }
			 }else{
			   $sql_temp  =$sql_temp."') ";			 
			 }
		  }
		}
	}

	$sql_final	 		=  	$sql." ".$sql_temp;
	$this->sql_string	=	$sql_final;
	$result		 		=  	mysqli_query($link, $sql_final) or die($sql_final);
	$id_user	 		=	mysqli_insert_id($link);
	$vector_exit[0]		=	$id_user;
	$vector_exit[1]		=   $sql_final;
	
	return $id_user;
}
//////////////////////////////////////////////////////////////////////////////////////////

function get_sql_string()
{  
	$sql		= "\\INSERT INTO ".$this->bd_table."(";
	$sql_temp	= "VALUES(";
	$numero_datos		=	count($this->datos);
	
	for($i=0; $i<$numero_datos; $i++){
		for($j=0; $j<=1; $j++){
			$is_null			=   0;
		  if($j==0){
		    $sql	= $sql.$this->datos[$i][$j];
			 if($i<$numero_datos-1){
			   $sql  =$sql.".";
			 }else{
			   $sql  =$sql.") ";			 
			 }
		  }else{
		//          echo "<br>vec ",$i." -j ".$j." - ".$this->datos[$i][$j];
			if (strcmp($this->datos[$i][$j],"null")==0){
		  		$sql_temp= $sql_temp.$this->datos[$i][$j];
				$is_null=1;
			}else{
			 $sql_temp= $sql_temp."\'".$this->datos[$i][$j];
			} 
			 if($i<$numero_datos-1){
			  if($is_null ==1){
			  	 $sql_temp  =  $sql_temp.".";
			  }else{
			    $sql_temp  =  $sql_temp."\.";
			  }
			 }else{
			   $sql_temp  =$sql_temp."\') ";			 
			 }
		  }
		}
	}

	$sql_final	 		=  	$sql." ".$sql_temp;
	$this->sql_string	=	$sql_final;

	return $this->sql_string;
	
}
//////////////////////////////////////////////////////////////////////////////////////////

function getup_sql_string()
{
	$sql		= "\\UPDATE  ".$this->bd_table." SET ";
	$sql_temp	= "WHERE ";
	$numero_datos		=	count($this->datos);
	
	for($i=0; $i<$numero_datos; $i++){
		for($j=0; $j<=1; $j++){
				if($i==0){
					$sql_temp=  $sql_temp.$this->datos[$i][$j]." = \'".$this->datos[$i][$j+1]."\'";
				}else{
					$sql=  $sql.$this->datos[$i][$j]." = \'".$this->datos[$i][$j+1]."\'";
				
				    if($i<$numero_datos-1){
					   $sql= $sql.",";
					}
				}
		   
		   $j++;
		}
	}


	$sql_final	 =  $sql." ".$sql_temp;
	$this->sql_string	=	$sql_final;

	return $this->sql_string;
 }
//////////////////////////////////////////////////////////////////////////////////////////

function Update_movimientos($link, $objeto,$id_registro){

   	   $sql_string				=   $objeto->getup_sql_string();

	   $fecha_hoy				=	date("Y-m-d",strtotime("now"));
   	   $row_tmovimiento			=	buscasql_exp("mov_tipo","*","id_tmov", $this->tipo_mov);
	   $bd_name_log				=	$this->bd_mov;
	   $bd_table_log			=   $this->bd_mtable;
	   $vector_log2[0][0]		=	"id_movimiento";
	   $vector_log2[0][1]		=	"null";
	   $vector_log2[1][0]		=	"fecha";
	   $vector_log2[1][1]		=	$fecha_hoy;
	   $vector_log2[2][0]		=	"tipo";
	   $vector_log2[2][1]		=	 $this->tipo_mov;
	   $vector_log2[3][0]		=	"descripcion";
	   $vector_log2[3][1]		=	$row_tmovimiento['tipo_movimiento'];
	   $vector_log2[4][0]		=	"registro_afectado";
	   $vector_log2[4][1]		=	$id_registro;
	   $vector_log2[5][0]		=	"usuario";
	   $vector_log2[5][1]		=	$this->id_usr;
   	   $vector_log2[6][0]		=	"string";
	   $vector_log2[6][1]		=	$sql_string;
	   $id_log					=	$this->bd_record($link);
}
//////////////////////////////////////////////////////////////////////////////////////////

function DeleteBD($link)
{
	$sql_delete				=  "DELETE FROM ".$this->bd_table."
								WHERE ".$this->datos[0][0]."='".$this->datos[0][1]."'";
	$result					=  mysqli_query($link, $sql_delete) or die ("Invalid query DELETE_OBJETO".$sql_delete);
}
//////////////////////////////////////////////////////////////////////////////////////////

function UpdBD($link)
{
	$sql		= "UPDATE  ".$this->bd_table." SET ";
	$sql_temp	= "WHERE ";
	$numero_datos		=	count($this->datos);
	
	for($i=0; $i<$numero_datos; $i++){
		for($j=0; $j<=1; $j++){
				if($i==0){
					$sql_temp=  $sql_temp.$this->datos[$i][$j]." = '".$this->datos[$i][$j+1]."'";
				}else{
					$sql=  $sql.$this->datos[$i][$j]." = '".$this->datos[$i][$j+1]."'";
				
				    if($i<$numero_datos-1){
					   $sql= $sql.",";
					}
				}
		   
		   $j++;
		}
	}


	$sql_final	 =  $sql." ".$sql_temp;
	$result		 =  mysqli_query($link, $sql_final) or die($sql_final);
	$id_user	 =	mysqli_insert_id($link);
 }
//////////////////////////////////////////////////////////////////////////////////////////

function __destruct() {
    // $this->AddUsuario;
   }
//////////////////////////////////////////////////////////////////////////////////////////
}

 function ConvertMinutes2Hours($Minutes)
{
    if ($Minutes < 0)
    {
        $Min = Abs($Minutes);
    }
    else
    {
        $Min = $Minutes;
    }
    $iHours = Floor($Min / 60);
    $Minutes = ($Min - ($iHours * 60)) / 100;
    $tHours = $iHours + $Minutes;
    if ($Minutes < 0)
    {
        $tHours = $tHours * (-1);
    }
    $aHours = explode(".", $tHours);
    $iHours = $aHours[0];
    if (empty($aHours[1]))
    {
        $aHours[1] = "00";
    }
    $Minutes = $aHours[1];
    if (strlen($Minutes) < 2)
    {
        $Minutes = $Minutes ."0";
    }
    $tHours = $iHours .":". $Minutes;
    return $tHours;
}
//////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
// Me dice cuentos renglones tiene la tabla
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

function renglones_tabla($link, $bd_table,$datos){
//$datos es el vector [nombre][valor]
	    $sql_temp				= 'SELECT *
 	         					   FROM '.$bd_table.'
								   WHERE '.$datos[0].'="'.$datos[1].'" ';
	  	$test_sql_temp			= mysqli_query($link, $sql_temp)or die ("Invalid query sql_matrix_usr".$sql_temp);
		$row_reporte			= buscasql_exp("reportes_main","*","id_reporte",$datos[1]);

		if($row_reporte['id_periodo']==1){
		$actividades		=23;
		}else{
		$actividades		=21;
		}

		
		$num_rows = mysqli_num_rows($test_sql_temp);
		
		$i					=0;
		$j					=0;
		
while ($row_actividades = mysqli_fetch_assoc($test_sql_temp)){
		$leng = strlen($row_actividades['nombre']);		
		
		if($leng >= 75 & $j < 16){
		   $i++;
		   $actividades = $actividades - .7;		   			
		}
		
		
		   $j++;
}


		$vec[0]	= $num_rows;
		$vec[1] = floor($actividades);


	return ($vec);
}
//////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
// Funcion Regresa el numero de dias que transcurren entre 2 fechas
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

function num_actcerradas($link, $bd_table,$datos){
//$datos es el vector [nombre][valor]
	    $sql_temp				= 'SELECT *
 	         					   FROM '.$bd_table.'
								   WHERE '.$datos[0].'="'.$datos[1].'" ';
	  	$test_sql_temp			= mysqli_query($link, $sql_temp)or die ("Invalid query sql_matrix_usr".$sql_temp);

		$num_rows = mysqli_num_rows($test_sql_temp);
		return ($num_rows);
}
//////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
// Funcion Regresa el numero de dias que transcurren entre 2 fechas
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

function codigos_de_error($codigo){

$vector[0]		=	"No se puso nombre al reporte o ya esta dado de alta";
$vector[]		=	"El nombre de la maquina esta repetido";
$vector[]		=	"El nombre de la Estacion esta repetido";

return($vector[$codigo]);
}
//////////////////////////////////////////////////////////////////////////////////////////

function codigos_de_error_tec($codigo){

$vector[0]		=	"No tienes capacitación para ejecutar este reporte";
$vector[]		=	"El nombre de la maquina esta repetido";
$vector[]		=	"El nombre de la Estacion esta repetido";

return($vector[$codigo]);
}
//////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
// Funcion Regresa el numero de dias que transcurren entre 2 fechas
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

function numero_actividades($link, $bd_table, $datos) {
    //$datos es el vector [nombre][valor]
    $sql_temp = 'SELECT *
                 FROM ' . $bd_table . '
                 WHERE ' . $datos[0] . '="' . $datos[1] . '" AND tipo_actividad = "ACCION" AND status = "ACTIVO"';
    $test_sql_temp = mysqli_query($link, $sql_temp) or die("Invalid query sql_matrix_usr" . $sql_temp);
    $num_rows = mysqli_num_rows($test_sql_temp);

    return ($num_rows);
}
//////////////////////////////////////////////////////////////////////////////////////////

function numero_actividades_completas($link, $bd_table, $datos, $semana, $anio) {
    $sql = 'SELECT *
            FROM   '.$bd_table.'
            WHERE  '.$datos[0].' = "'.$datos[1].'"
              AND  semana = '.$semana.'
              AND  anio   = '.$anio.'
              AND  (aplica IS NULL OR aplica = "APLICA")';
    $res = mysqli_query($link, $sql) or die("Invalid query ".$sql);

    return mysqli_num_rows($res);
}
//////////////////////////////////////////////////////////////////////////////////////////

function numero_actividades_noaplica($link, $bd_table, $datos, $semana, $anio) {
    $sql = 'SELECT *
            FROM   '.$bd_table.'
            WHERE  '.$datos[0].' = "'.$datos[1].'"
              AND  semana = '.$semana.'
              AND  anio   = '.$anio.'
              AND  aplica = "NO APLICA"';
    $res = mysqli_query($link, $sql) or die("Invalid query ".$sql);
	
    return mysqli_num_rows($res);
}
//////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
// Funcion Regresa el numero de dias que transcurren entre 2 fechas
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

function dias_transcurridos($fecha1, $fecha2)
{
$date_diff = ceil(abs(strtotime($fecha1)-strtotime($fecha2)) / 86400);

return($date_diff);
}
//////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
// Funcion Regresa el numero de dias que transcurren entre 2 fechas
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

function valida_fecha_anterior($fecha){
$anio				= date("Y",strtotime($fecha));
$FECHA_INICIO		= fecha_inicio_anio($anio);
$num_semana			= semanas_transcurridas($FECHA_INICIO,$fecha);
return($num_semana);
}
//////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
// Funcion Regresa el numero de dias que transcurren entre 2 fechas
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

function semanas_transcurridas($fecha1,$fecha2){
$date_diff = ceil(abs(strtotime($fecha1)-strtotime($fecha2)) / 86400);
$semanas	= ceil($date_diff/7);
$sem		= $semanas / 4;
if($date_diff%7 ==0){
	$semanas++;
	$sem = $sem + .25;
}

$temp		= floor($sem);
$temp2		= ($sem - $temp)*100;

if($temp2 == 0){
$semana		= 1;
}else if($temp2==25){
$semana		= 2;

}else if($temp2==50){
$semana		= 3;

}else if($temp2==75){
$semana		= 4;

}

$dias		=   $semanas*7;

$domingo	=   suma_dias($fecha1,$dias);

$vector[0]	= $semanas;   //SEMANA ACTUAL
$vector[1]  = $semana;    // SEMANA DEL REPORTE MENSUAL 1 2 3 4
$vector[2]	= $domingo;    //FECHA INICIO
$vector[3]	= suma_dias($domingo,6);   //FECHA FIN

return($vector);
}
//////////////////////////////////////////////////////////////////////////////////////////

function dias_semana($semana,$fecha_inicio){
	
	$semana				= $semana -1;
	$dias_transcurridos	= $semana *7;

	$domingo	=   suma_dias($fecha_inicio,$dias_transcurridos);

 
 	
	for($i=0; $i<=6; $i++){
		$vec[$i]	= suma_dias($domingo,$i);
		
	}

	return($vec);
}
//////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
// Funcion regresa cadena de strings con maquinas que tecnico maneja
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

function proxima_impresion($id_reporte){
// numero de reporte
	$row_reporte		= buscasql_exp("reportes_main","*","id_reporte",$id_reporte);
	$row_periodo		= buscasql_exp("periodos","*","id",$row_reporte['id_periodo']);
	$FECHA_ACTUAL		= date("Y-m-d",strtotime ("now"));
	$FECHA_STAR			= fecha_inicio_anio(2009);
	 $fecha_inicio	= $row_reporte['fecha_mantto'];

	if($row_periodo['id']==1 || $row_periodo['id']==2){  //Diario y Semanal
		// Impresion este viernes
		// no se necesita checar fecha de mantto

		$dia_semana		= date("w",strtotime ("now"));
	
	if($dia_semana <= 5){
		//Este Viernes
			$dias_antes_viernes = 5- $dia_semana;
			$fecha_viernes		= suma_dias($FECHA_ACTUAL,$dias_antes_viernes);
		}else{
		//Proximo Viernes
			$fecha_viernes		= suma_dias($FECHA_ACTUAL,6);
		}	
	}
	else if($row_periodo['id']==9)  //Quincenal
	{  // Una semana si otra no
	   // Fecha de inicio y semana
	    $fecha_inicio	= $row_reporte['fecha_mantto'];
	   	$date_diff 		= ceil(abs(strtotime($fecha_inicio)-strtotime($FECHA_ACTUAL)) / 86400);
	   	$semanas		= ceil($date_diff/7);
		$dia_semana		= date("w",strtotime ("now"));
		//valida menor ke cero todavia no empieza
		
		if($semanas < 0){
		// La semana todavia no llega
		$fecha_viernes	= $row_reporte['fecha_mantto'];
		
		}
		else
		{
		$semana_poi		=	semana_par_impar($semanas);
		if($semana_poi == 1){   //Semana par
		// Se imprimira la proxima semana
			$dias_antes_viernes = 6 - $dia_semana;
			$proximo_viernes	= 6 + $dias_antes_viernes;
			$fecha_viernes		= suma_dias($FECHA_ACTUAL,$proximo_viernes);

		}else{
		//Se debe imprimir esta semana
			$dias_antes_viernes = 5- $dia_semana;
			$fecha_viernes		= suma_dias($FECHA_ACTUAL,$dias_antes_viernes);
		}
	}
	
	}
	else if($row_periodo['id']==3 || $row_periodo['id']==6 || $row_periodo['id']==7 || $row_periodo['id']==8)  //Mensual escalonado
	{  // Mensual escalonado
	  
	    $fecha_inicio	= $row_reporte['fecha_mantto'];
	   	$date_diff 		= ceil(abs(strtotime($fecha_inicio)-strtotime($FECHA_ACTUAL)) / 86400);
	   	$semanas		= ceil($date_diff/7);
		$dia_semana		= date("w",strtotime ("now"));

		if($semanas < 0){
			// Si el reporte todavia no se debe de imprimir
			$fecha_viernes	= $row_reporte['fecha_mantto'];
		}
		else
		{
			$date_diff 		= ceil(abs(strtotime($FECHA_STAR)-strtotime($FECHA_ACTUAL)) / 86400);
	   		$semanas		= ceil($date_diff/7);
			$sem		= $semanas / 4;
			$temp		= floor($sem);
			$temp2		= ($sem - $temp)*100;
			if($temp2==0){
				$temp3		=1;
			}else if($temp2==25){
				$temp3		=2;
			}else if($temp2==50){
				$temp3		=3;
			}else if($temp2==75){
				$temp3		=4;
			}

			if($row_periodo['id']==3 & $temp2 == 75){ // Si la semana es 75 se imprime este viernes
			 // semana 1
			    $dias_antes_viernes = 5- $dia_semana;
				$fecha_viernes		= suma_dias($FECHA_ACTUAL,$dias_antes_viernes);
			}
			else if ($row_periodo['id']==6 & $temp2 == 0)
			{
			    $dias_antes_viernes = 5- $dia_semana;
				$fecha_viernes		= suma_dias($FECHA_ACTUAL,$dias_antes_viernes);
			}
			else if ($row_periodo['id']==7 & $temp2 == 25)
			{
			    $dias_antes_viernes = 5- $dia_semana;
				$fecha_viernes		= suma_dias($FECHA_ACTUAL,$dias_antes_viernes);
			}
			else if ($row_periodo['id']==8 & $temp2 == 50)
			{
			    $dias_antes_viernes = 5- $dia_semana;
				$fecha_viernes		= suma_dias($FECHA_ACTUAL,$dias_antes_viernes);
			}
			else
			{
			 
			 $i = $temp3;
			  if($row_periodo['id']==3){
			    $temp3	= 4;
			  }else if($row_periodo['id']==6){
			  $temp3	= 1;
			  }else if($row_periodo['id']==7){
			  $temp3	= 2;
			  }else if($row_periodo['id']==8){
			  $temp3	= 3;
			  }
				$j = 0;

				do{								
   				 $i++;
				 $j++;
					if($i >=5){
				  	$i =1;
					}
				 if($j>=4){
				   break;
				 }
				}while($temp3 != $i);

			    $dias_antes_viernes = 5- $dia_semana;
				$tem_dias			= ($j*7) +  $dias_antes_viernes;
				$fecha_viernes		= suma_dias($FECHA_ACTUAL,$tem_dias);
			}
		}
		
	}
	else if($row_periodo['id']==10)  //Bi Mestral
	{  
		// Bimestral
		$fecha_inicio	= $row_reporte['fecha_mantto'];
	   	$date_diff 		= ceil(abs(strtotime($fecha_inicio)-strtotime($FECHA_ACTUAL)) / 86400);
	   	$semanas		= ceil($date_diff/7);
		$dia_semana		= date("w",strtotime ("now"));

		if($semanas < 0){
			// Si el reporte todavia no se debe de imprimir
			$fecha_viernes	= $row_reporte['fecha_mantto'];
		}
		else
		{  // Se debe de imprimir 1 mes si otro mes no
		   // Se toma como base la fecha de inicio????
		   // o la fecha de inicio natural // meses impar
		   // se imprime siempre que el mes sea par y .75
			$date_diff 		= ceil(abs(strtotime($fecha_inicio)-strtotime($FECHA_ACTUAL)) / 86400);
	   		$semanas		= ceil($date_diff/7);
			$sem			= $semanas / 4;
			$revision_mes	= floor($sem);
			$mes_par_impar	= semana_par_impar($revision_mes);
			
			//echo $revision_mes;
			//echo "<br>";
			//echo $sem;
			//echo "<br>";
			if($mes_par_impar == 1){ //Mes par
				// Se imprime la ultima semana par del mes
				$residuo	=  $sem-$revision_mes;
				if($residuo == .75)
				{ // Se imprime esta semana
					$dias_antes_viernes = 5- $dia_semana;
					$fecha_viernes		= suma_dias($FECHA_ACTUAL,$dias_antes_viernes);
				}
				else 
				{
					//echo $residuo;

						$temp3		=0;
				 	if($residuo==0){
						$temp3		= 3;
					}else if($residuo==.25){
						$temp3		= 2;
					}else if($residuo==.50){
						$temp3		= 1;
					}
				
					$dias_antes_viernes = 5- $dia_semana;
					$tem_dias			= ($temp3*7) +  $dias_antes_viernes;
					$fecha_viernes		= suma_dias($FECHA_ACTUAL,$tem_dias);
				}
			}
			else   //Mes  es impar
			{
						$residuo	= $sem -$revision_mes;
						$temp3		=0;
						//echo $residuo;

					if($residuo==0){
						$temp3		=4;
					}else if($residuo==.25){
						$temp3		=3;
					}else if($residuo==.50){
						$temp3		=2;
					}else if($residuo==.75){
						$temp3		=1;
					}
			
					$dias_antes_viernes = 5- $dia_semana;
					$tem_dias			= ($temp3*7) + (3 * 7)  +  $dias_antes_viernes;
					$fecha_viernes		= suma_dias($FECHA_ACTUAL,$tem_dias);
			}
		}
	}
	else if($row_periodo['id']==11)  //
	{  // Trimestral
		$fecha_inicio	= $row_reporte['fecha_mantto'];
	   	$date_diff 		= ceil(abs(strtotime($fecha_inicio)-strtotime($FECHA_ACTUAL)) / 86400);
		$dia_semana		= date("w",strtotime ("now"));


		if($date_diff <0)
		{ // Si es menor que 0 entonces no ha iniciado
			$fecha_viernes	= $row_reporte['fecha_mantto'];
		}
		else
		{ 
	   		$semanas		= ceil($date_diff/7);
			$temp_residuo	= $semanas % 12;
			//echo $semanas;
			//echo "<br>";
			//echo $temp_residuo;
			if($temp_residuo == 0)
			{ // imprime esta semana
				$dias_antes_viernes = 5- $dia_semana;
				$fecha_viernes		= suma_dias($FECHA_ACTUAL,$dias_antes_viernes);
			}		 
		 	else
			{
				$temp_primera_impresion	= $semanas / 12;
				
				if($temp_primera_impresion < 1){
					$dias_antes_viernes = 5- $dia_semana;
					$fecha_viernes		= suma_dias($FECHA_ACTUAL,$dias_antes_viernes);
				}else{
					$temp_semanas_faltantes	= (12 - $temp_residuo);
					$temp_semanas_dias		= $temp_semanas_faltantes * 7;
					$dias_antes_viernes 	= 5- $dia_semana;
					$total					= $temp_semanas_dias + $dias_antes_viernes;
					$fecha_viernes			= suma_dias($FECHA_ACTUAL,$total);
				}
			}
		}		
			
	}
	else if($row_periodo['id']==4 )  //Semestral
	{  // Semestral
		$fecha_inicio	= $row_reporte['fecha_mantto'];
	   	$date_diff 		= ceil(abs(strtotime($fecha_inicio)-strtotime($FECHA_ACTUAL)) / 86400);
		
		$dia_semana		= date("w",strtotime ("now"));
		//echo 'date_diff:'.$date_diff;
		//echo '<br><br>';
		if($date_diff <0)
		{ // Si es menor que 0 entonces no ha iniciado
		
			$fecha_viernes	= $row_reporte['fecha_mantto'];
		}
		else
		{ 
	   		$semanas		= ceil($date_diff/7);
			$temp_residuo	= $semanas % 24;
			
			//echo 'semanas: '.$semanas;
			//echo "<br><br>";
			//echo 'residuo: '.$temp_residuo;
				//	echo "<br><br>";
			if($temp_residuo == 0)
			{ // imprime esta semana
				$dias_antes_viernes = 5- $dia_semana;
				$fecha_viernes		= suma_dias($FECHA_ACTUAL,$dias_antes_viernes);
			}		 
		 	else
			{
				$temp_primera_impresion	= $semanas / 24;
				
			//	echo 'temp: '.$temp_primera_impresion;
				
									//echo "<br><br>";

				
				
				if($temp_primera_impresion == 1){
									echo 'aki 0';

					$dias_antes_viernes = 5- $dia_semana;
					$fecha_viernes		= suma_dias($FECHA_ACTUAL,$dias_antes_viernes);
				}else{
					$temp_semanas_faltantes	= (24 - $temp_residuo);
					
				//	echo 'sem f'.$temp_semanas_faltantes;
					
					$temp_semanas_dias		= $temp_semanas_faltantes * 7;
					$dias_antes_viernes 	= 5- $dia_semana;
					$total					= $temp_semanas_dias + $dias_antes_viernes;
					//									echo "<br><br>";

				//	echo $total;
					
			//		echo $FECHA_ACTUAL;
					$fecha_viernes			= suma_dias($FECHA_ACTUAL,$total);
				}
			}
		}		
	}
	else if($row_periodo['id']==5 )  //Anual
	{ 
		$fecha_inicio	= $row_reporte['fecha_mantto'];
	   	$date_diff 		= ceil(abs(strtotime($fecha_inicio)-strtotime($FECHA_ACTUAL)) / 86400);
		$dia_semana		= date("w",strtotime ("now"));
		//echo "anual<br>";
		if($date_diff <0)
		{ // Si es menor que 0 entonces no ha iniciado
		
			$fecha_viernes	= $row_reporte['fecha_mantto'];
		}
		else
		{ 
	   		$semanas		= floor($date_diff/7);
			$temp_residuo	= $semanas % 52;
			//echo $semanas;
			//echo "<br>";
			//echo $temp_residuo;
			if($temp_residuo == 0)
			{ // imprime esta semana
				$dias_antes_viernes = 5- $dia_semana;
				$fecha_viernes		= suma_dias($FECHA_ACTUAL,$dias_antes_viernes);
			}		 
		 	else
			{
				$temp_semanas_faltantes	= (52 - $temp_residuo);
				$temp_semanas_dias		= $temp_semanas_faltantes * 7;
				$dias_antes_viernes 	= 5- $dia_semana;
				$total					= $temp_semanas_dias + $dias_antes_viernes;
				$fecha_viernes			= suma_dias($FECHA_ACTUAL,$total);
			}
		}		
	}
  return($fecha_viernes);
}
//////////////////////////////////////////////////////////////////////////////////////////
//hirshindustries.com/global
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
// Funcion regresa cadena de strings con maquinas que tecnico maneja
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
function semana_par_impar($number){
	$semana		= 0;

if( $odd = $number%2 )
{
    // $odd == 1; the remainder of 25/2
    $semana = 2;
}
else
{
    // $odd == 0; nothing remains if e.g. $number is 48 instead,
    // as in 48 / 2
    $semana = 1;
}

return ($semana);
}
//////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
// Funcion regresa cadena de strings con maquinas que tecnico maneja
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

function fecha_inicio_anio($anio){
//Si el 26 de diciembre es domingo es primera semana del anio proximo
	$f_fecha 		= "01-01";
	//$anio			= date("Y",strtotime ("now"));
	$fecha_inicio	= $anio."-".$f_fecha;
	$dia_semana		= date("w",strtotime ($fecha_inicio));
	
	if($dia_semana > 0 & $dia_semana <= 6){
		// entra cuando el inicio no es una fecha del anio
		do{
		
		  $fecha_temp	= suma_dias($fecha_inicio,-1);
		  $fecha_inicio	= $fecha_temp;

		
		}while(date("w",strtotime($fecha_temp))!=0);
		
		
		
	}
    return($fecha_inicio);
}
//////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
// Funcion regresa cadena de strings con maquinas que tecnico maneja
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

function revisa_maquinas_asignadas($link, $id_usuario, $id_area)
{

		$sql_maquinas							=  "SELECT * FROM tecnicos
													WHERE  id_area='".$_SESSION['usr_permisos'][4]."' AND status='ACTIVO'";	 
		$result_maquinas						=  mysqli_query($link, $sql_maquinas) or die ("Invalid query usuarios".$sql_maquinas);

}
//////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
// Funcion me pasa las maquinas en las que el tecnico esta capacitado
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

function maquinas_tecnico($link, $id_tecnico, $id_area)
{
    $vector = [];

    /* cada fila de la tabla “tecnicos” representa una asignación
       (id_tecnico  –  id_maquina)                              */
    $sql = "SELECT m.nombre
              FROM tecnicos  t
              JOIN maquinas  m ON m.id = t.id_maquina
             WHERE t.id_tecnico = $id_tecnico
             ORDER BY m.nombre ASC";          // ← orden alfabético directo
    $res = mysqli_query($link,$sql) or die($sql);

    while($row = mysqli_fetch_assoc($res)){
        $vector[] = $row['nombre'];           // sólo el nombre
    }
    sort($vector, SORT_FLAG_CASE | SORT_STRING);

    return $vector;
}
//////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
// Funcion para dar formato a una  cadena ejemplo:  "Linea de Empaque", Mayuscurlas en Cada Oracion 
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

function formato_a_cadena($string){

	$vector = explode(" ",strtolower($string));
	$new_string	="";

	foreach ($vector as &$value) {
		$temp = strlen($value);
		if($temp > 3){
   			$value = ucfirst(strtolower($value));
    	}
		
  		$new_string = $new_string.$value;
  		$new_string = $new_string." ";
	}
   unset($vector);
   unset($string);
   return($new_string);
}
//////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
// Nombre de semana
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

function nombre_periodo($id_periodo){
    $row_periodo = buscasql_exp("periodos","*","id",$id_periodo);

    // Validar si no encontró nada
    if (!is_array($row_periodo)) {
        // Retornar algo por defecto, o un string vacío:
        return "Desconocido";
    }

    // Ya con array
    if ($row_periodo['nombre'] === "Mensual") {
        return "Mensual - " . $row_periodo['impresion'];
    } else {
        return $row_periodo['nombre'];
    }
}
//////////////////////////////////////////////////////////////////////////////////////////

       class barra{
       var $color;
	   var $alto;
	   var $ancho;
	   var $nombre;
//////////////////////////////////////////////////////////////////////////////////////////
	   function barra($nombre,$color,$alto,$ancho=10){
	      $this->nombre=$nombre;
	      $this->color=$color;
	      $this->alto=$alto;
	      $this->ancho=$ancho;
	   }
//////////////////////////////////////////////////////////////////////////////////////////
       }

       class graficaBarras{
	   var $elementos;
           var $titulo;

//////////////////////////////////////////////////////////////////////////////////////////
           function graficaBarras(){
	       $this->elementos=array();
	       $this->titulo="";
           }
//////////////////////////////////////////////////////////////////////////////////////////

           function fijarValor($nombre,$color,$alto,$ancho=10){
	       $barra = new barra($nombre,$color,$alto,$ancho);
	       $this->elementos[]=$barra;
	   }
//////////////////////////////////////////////////////////////////////////////////////////

           function fijarTitulo($titulo){
	       $this->titulo=$titulo;
	   }
//////////////////////////////////////////////////////////////////////////////////////////	   

           function dibuja(){
		   		$temp_valor					=	0;
				$mayor						=   0;
				$multiplicador				=   0;
				$total						=   0;
				$valor_pareto				=	0;
		   	for($i=0;$i< count($this->elementos);$i++){
				$total						=	$total + $this->elementos[$i]->alto;
				if($i==0){
					$mayor					=  $this->elementos[$i]->alto;
				}else{
				   if($mayor < $this->elementos[$i]->alto){
				   		$mayor				=	$this->elementos[$i]->alto;
				   }
				}			
		    }
			
				$valor_pareto				=  ($total*80)/100;

			if($mayor <= 10){
				$multiplicador				=   20;
			}else if($mayor > 10 & $mayor <= 40 ){
				$multiplicador				=   14;
			}else if($mayor > 40 & $mayor <= 60 ){
				$multiplicador				=   5;
			}else if($mayor > 60 & $mayor <= 100 ){
				$multiplicador				=   3;
			}else if($mayor > 100 & $mayor <= 200 ){
				$multiplicador				=   1.8;
			}else if($mayor > 200 & $mayor <= 400 ){
				$multiplicador				=   1.2;
			}else if($mayor > 400 & $mayor <= 600 ){
				$multiplicador				=   .7;
			}else if($mayor > 600 & $mayor <= 800 ){
				$multiplicador				=   .5;
			}else if($mayor > 800  ){
				$multiplicador				=   .2;
			}
			
	      if(count($this->elementos)==0) return 0;
	      echo "<TABLE BORDER='0'>\n";
	      if($this->titulo){
  	         echo "<TR><TD CLASS='titulo'>$this->titulo</TD></TR>";
	         echo "<TR><TD></TD></TR>\n";
	      }
	      echo "<TR><TD>";
	      echo "<DIV>\n";
		  	$temp				=	$valor_pareto; 
	      for($i=0;$i<count($this->elementos);$i++){
		  	$temp				= 	$temp - $this->elementos[$i]->alto;
			if($temp <=0){
				$this->elementos[$i]->color			=  "blue";
			}else{
				$this->elementos[$i]->color			=  "red";
			
			}
  	          echo "<SPAN STYLE='";
		  echo "width:".$this->elementos[$i]->ancho."; ";
		  echo "height:".($this->elementos[$i]->alto*$multiplicador)."; ";
		  echo "background-color:".$this->elementos[$i]->color.";";
		  echo "'>".$this->elementos[$i]->alto."</SPAN>\n";
	      }
	      echo "</DIV></TD></TR>\n";
	      echo "<TR><TD><HR></TD></TR>\n";
	      echo "<TR><TD CLASS='pie'>";
	      echo "<DIV>\n";
	      for($i=0;$i<count($this->elementos);$i++){
  	          echo "<SPAN STYLE='";
		  echo "width:".$this->elementos[$i]->ancho.";'>";
  	          echo $this->elementos[$i]->nombre."</SPAN>\n";
	      }
	      echo "</DIV></TD></TR>\n";
	      echo "</TABLE><BR>\n";
           }
//////////////////////////////////////////////////////////////////////////////////////////

      }

      class GraficaBarrasHorizontal extends GraficaBarras{
//////////////////////////////////////////////////////////////////////////////////////////
           function dibuja(){
		   		$temp_valor					=	0;
				$mayor						=   0;
				$multiplicador				=   0;
				$total						=   0;
				$valor_pareto				=	0;
		   	for($i=0;$i< count($this->elementos);$i++){
				$total						=	$total + $this->elementos[$i]->alto;
				if($i==0){
					$mayor					=  $this->elementos[$i]->alto;
				}else{
				   if($mayor < $this->elementos[$i]->alto){
				   		$mayor				=	$this->elementos[$i]->alto;
				   }
				}			
		    }
				$valor_pareto				=  ($total*80)/100;

			if($mayor <= 10){
				$multiplicador				=   20;
			}else if($mayor > 10 & $mayor <= 40 ){
				$multiplicador				=   14;
			}else if($mayor > 40 & $mayor <= 60 ){
				$multiplicador				=   5;
			}else if($mayor > 60 & $mayor <= 100 ){
				$multiplicador				=   3;
			}else if($mayor > 100 & $mayor <= 200 ){
				$multiplicador				=   1.8;
			}else if($mayor > 200 & $mayor <= 400 ){
				$multiplicador				=   1.2;
			}else if($mayor > 400 & $mayor <= 600 ){
				$multiplicador				=   .7;
			}else if($mayor > 600 & $mayor <= 800 ){
				$multiplicador				=   .5;
			}else if($mayor > 800  ){
				$multiplicador				=   .2;
			}

	      if(count($this->elementos)==0) return 0;
	      echo "<TABLE BORDER='0'>\n";
	      if($this->titulo){
  	         echo "<TR><TD COLSPAN='3' CLASS='titulo'>$this->titulo</TD></TR>";
	         echo "<TR><TD COLSPAN='3'></TD></TR>\n";
	      }
		  		  
	      echo "<TR><TD>";
	      echo "<DIV>\n";
	      for($i=0;$i<count($this->elementos);$i++){
  	          echo "<SPAN STYLE='border:2px solid white; ";
		  echo "line-height:".$this->elementos[$i]->ancho."px; ";
		  echo "height:".$this->elementos[$i]->ancho.";'>";
  	          echo $this->elementos[$i]->nombre."</SPAN><BR>\n";
	      }
		  		  
	      echo "</DIV></TD>\n";
	      echo "<TD BGCOLOR='silver'></TD>\n";
	      echo "<TD>";
	      echo "<DIV STYLE='text-align:left;'>\n";
		  	$temp				=	$valor_pareto; 

	      for($i=0;$i<count($this->elementos);$i++){
		  	$temp				= 	$temp - $this->elementos[$i]->alto;
			if($temp <=0){
				$this->elementos[$i]->color			=  "blue";
			}else{
				$this->elementos[$i]->color			=  "red";
			
			}
		  
  	      echo "<SPAN STYLE='border:2px solid white; text-align:right; "; 
		  echo "line-height:".$this->elementos[$i]->ancho."px; ";
		  echo "width:".($this->elementos[$i]->alto*$multiplicador)."; ";
		  echo "height:".$this->elementos[$i]->ancho."; ";
		  echo "background-color:".$this->elementos[$i]->color.";";
		  echo "'>".$this->elementos[$i]->alto."</SPAN><BR>\n";
	      }
	      echo "</DIV></TD></TR>\n";
	      echo "</TABLE><BR>\n";
           }
//////////////////////////////////////////////////////////////////////////////////////////
      }

function user_capture_errors($link, $id_error, $date, $user, $shift){
	
	$today						=   date("Y-m-d",strtotime("now"));
	$time						= 	date("H:i:s");
   	$sql_week_master			= 	"SELECT * FROM qc_week_master 
									 WHERE date_start<='".$today."' AND date_end>'".$today."'" ;
	$result_week				= 	mysqli_query($link, $sql_week_master) or die ("Invalid query insert_maestro_sc".$sql_week_master);
	$row_week 					= 	mysqli_fetch_assoc($result_week);
	$id_smaster					=	0;
				
	if(strcmp($shift,"CCB")==0 || strcmp($shift,"CCD")==0){	
		$time_array 		= 	explode(":",$time);
		$day1_array			=	$today;
		//$day2_array			=   $row_week[''];
		$time_mk 			= 	mktime($time_array[0],$time_array[1],$time_array[2],0,0,0);
		$time_ini			= 	mktime(18,0,0,0,0,0);
		//echo $time_mk;
		//echo "<br>";
				
		if($time_mk>=$time_ini){
			$sql_shift_master			= 	"SELECT * FROM qc_shift_master 
											 WHERE shift='".$shift."' AND date_start='".$today."'" ;
			$result_smaster				= 	mysqli_query($link, $sql_shift_master) or die ("Invalid query insert_maestro_sc".$sql_shift_master);
			//echo $sql_shift_master;

		}else{
			$sql_shift_master			= 	"SELECT * FROM qc_shift_master 
											 WHERE shift='".$shift."' AND date_end='".$today."'" ;
			$result_smaster				= 	mysqli_query($link, $sql_shift_master) or die ("Invalid query insert_maestro_sc".$sql_shift_master);
						
		}
			$row_smaster 					= 	mysqli_fetch_assoc($result_smaster);
			$id_smaster						=   $row_smaster['id'];
			
			
			$sql_defects_qc					=  "SELECT * FROM qc_defects
												WHERE  id_defect='".$id_error."' AND user='".$user."' AND id_week='".$row_week['id']."'
												AND id_smaster='".$id_smaster."'";
		   	$result_defects				 	= 	mysqli_query($link, $sql_defects_qc) or die ("Invalid query Movimientos");
			$num_rows 						=  mysqli_num_rows($result_defects);
		
		}else{
		
			$sql_defects_qc					=  "SELECT * FROM qc_defects
												WHERE  id_defect='".$id_error."' AND user='".$user."' AND date='".$date."'
												AND shift='".$shift."'";
		   	$result_defects				 	= 	mysqli_query($link, $sql_defects_qc) or die ("Invalid query Movimientos");
			$num_rows 						=  mysqli_num_rows($result_defects);
		
		}

	
	
			return($num_rows);
}
//////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function produccion($link, $id_error, $date, $user, $shift){
			
	
			$sql_defects_qc					=  "SELECT * FROM qc_defects
												WHERE  id_defect='".$id_error."' AND user='".$user."' AND date='".$date."'
												AND shift='".$shift."'";
		   	$result_defects				 	= 	mysqli_query($link, $sql_defects_qc) or die ("Invalid query Movimientos");
			$num_rows 						=  mysqli_num_rows($result_defects);
			return($num_rows);
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function check_catdef($link, $id_area){

			$setup_ok						=  0;
			$sql_categories_qc				=  "SELECT * FROM qc_categories
												WHERE id_area='".$id_area."'";
		   	$result_categories			 	= 	mysqli_query($link, $sql_categories_qc) or die ("Invalid query Movimientos");


			while ($row_cat = mysqli_fetch_assoc($result_categories))
    			{ 
					
					$sql_defects_qc		=  "SELECT * FROM qc_defects_setup
												WHERE id_category='".$row_cat['id']."'";
		   			$result_defects	 	= 	mysqli_query($link, $sql_defects_qc) or die ("Invalid query Movimientos");
					while ($row_defects = mysqli_fetch_assoc($result_defects))
    					{ 
						$setup_ok		=  1;
							
						}
				}

	return($setup_ok);
}
//////////////////////////////////////////////////////////////////////////////////////////
function checkdefects($link, $id_category){

	$item_show					=   0;
	$sql_qc_cat					= 	"SELECT * FROM qc_defects_setup
									 WHERE id_category='".$id_category."'";
	$vector[0]					=   1;
	$vector[]					=   "sql_qc_categories";
	$result_sql_qc		 		= 	mysqli_query($link, $sql_qc_cat) or die (error($vector));
	
	if (mysqli_num_rows($result_sql_qc) != 0){
			$item_show			=   1;
	}			

	return($item_show);
}
//////////////////////////////////////////////////////////////////////////////////////////

function security_ramdom_key(){
$num = rand(0, 9);
$num1 = rand(0, 9);
$num2 = rand(0, 9);
$num3 = rand(0, 9);
$num4 = rand(0, 9);
$num5 = rand(0, 9);
$code = $num . $num1 . $num2 . $num3 . $num4 . $num5;

return($code);
}
//////////////////////////////////////////////////////////////////////////////////////////

function checkcategories($link, $id_area){
	$item_show					=   0;
	$sql_qc_cat					= 	"SELECT * FROM qc_categories
									 WHERE id_area='".$id_area."'";
	$vector[0]					=   1;
	$vector[]					=   "sql_qc_categories";
	$result_sql_qc		 		= 	mysqli_query($link, $sql_qc_cat) or die (error($vector));
	
	if (mysqli_num_rows($result_sql_qc) != 0){
			$item_show			=   1;
	}			

	return($item_show);
}
//////////////////////////////////////////////////////////////////////////////////////////

function error($vector){
	$string_bd_error			="BD There was an error trying to connect to ";
	// ERROR 1					Quality_1 sql_qc_area

	if($vector[0] ==1){
		// Error BD
		$string_error		=  $string_bd_error." ".$vector[1];
		js_alert($string_error);
	}

	if($vector[0][0] ==2){
	   // Error de campos
		$i					= 0;
		$string				= "";
		$j					= 0;
		$cont				= 0;
		$elementos			= 0;
		$temp			= "";

		foreach ($vector as $v1) {
   	  		foreach ($v1 as $v2) {
			if($i>=1){
				$temp[$j][$cont]		=  $v2;
				
				$cont++;
			}
		
   			$i++;
			}
			$elementos			= $cont;
			$cont				= 0;
			$j++;
		}
			
		for($i=0;  $i<$elementos; $i++){
			
		$string					= $string.$temp[0][$i].": ".$temp[1][$i]."  \\n";


		}
	   
		js_alert($string);
	}

}
//////////////////////////////////////////////////////////////////////////////////////////

function name_format($apaterno, $amanterno, $nombre){

	$name_format					= "";
	$lenght_apaterno				= strlen($apaterno);
	$lenght_amaterno				= strlen($amanterno);
	$lenght_nombre					= strlen($nombre);

	if($lenght_apaterno>0){
		$name_format				= $apaterno.", ".$nombre;
	
	}else{
			$name_format			= $nombre;

	}

	return($name_format);
}
//////////////////////////////////////////////////////////////////////////////////////////

function clave_cntldocumentos($link, $id_ruta){

		   $row_ruta			=   buscasql_exp("ruta_doctos","*","id",$id_ruta);
		   $area				=   $row_ruta['id_area'];
		   $procedimientos		=   $row_ruta['id_doc'];

		   $sql_test			=  "SELECT * FROM documentos
		   							WHERE id_ruta ='".$id_ruta."' ORDER BY contador DESC";
		   $result_test 		= 	mysqli_query($link, $sql_test) or die ("Invalid query insert_maestro_sc".$sql_test);
		   $row_test 			= 	mysqli_fetch_assoc($result_test);
		   $temp_cont			=   $row_test['contador'];
		   $numeracion			=   numeracion_formato($temp_cont);
		   $row_area			=	buscasql_exp("areas","*","id_area",$area); 
		   $row_procedimiento	=	buscasql_exp("procedimientos","*","id_procedimientos",$procedimientos); 
		   $clave				=   $row_procedimiento['clave']."-".$row_area['clave'];
		   $clave				=   $clave.$numeracion;

return($clave);
}
//////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////////////////
//                     CLASE PARA VERIFICAR ERRORES Y CARGAR ARCHIVO BD									//
//////////////////////////////////////////////////////////////////////////////////////////////////////////

class file_check{
 protected $nombre_origen;
 protected $origen;
 protected $error;
 protected $size;
 protected $extencion;
 protected $destino;
 protected $producto;

//////////////////////////////////////////////////////////////////////////////////////////
function file_check($vector,$bd_name,$id){
 $this->nombre_origen				=  $vector['name'];
 $this->origen						=  $vector['tmp_name'];
 $this->error						=  $vector['error'];
 $this->size						=  $vector['size'];
 $temp								=  explode(".",$this->nombre_origen);
 $this->extencion					=  $temp[1];
 $row_temp							=  buscasql_exp($bd_name,"*","id",$id);
 $this->destino						=  $row_temp['ruta']; 
 
}
//////////////////////////////////////////////////////////////////////////////////////////

function move_file(){
 $dest					= $this->destino."\\".$this->nombre_origen;
  if ( move_uploaded_file( $this->origen, $dest ) ) { 
	
 }else{

  }   
  
}
//////////////////////////////////////////////////////////////////////////////////////////

}

function numeracion_formato($numeracion){

	$numeracion			= $numeracion + 1;
	$longitud			= strlen($numeracion);
	$falta				=  3 - $longitud;
	$clave				= $numeracion;
	
	for($i=0; $i<$falta; $i++){
	  $clave		= "0".$clave;
	}

	return($clave);
}

//////////////////////////////////////////////////////////////////////////////////////////

class get_webpage_info{
	public $web_address;
	public $encuentra;
	public $finaliza;
	public $texto_noticia;
	public $longitud_final;

//////////////////////////////////////////////////////////////////////////////////////////
 public function __construct($vector){
	$this->web_address			= $vector[0];   //pagina
	$this->encuentra			= $vector[1];   // inicio
	$this->finaliza				= $vector[2];   //   fin
	$this->longitud_final		= strlen($this->finaliza);
 }
//////////////////////////////////////////////////////////////////////////////////////////

function get_page(){
		$source				= fopen($this->web_address, "r"); 
		$pre_TEXT			= "";

		 if ($source) {
			while (!feof($source)) {
        		$pre_TEXT = fgets($source, 2000);
        		$this->texto_noticia = $this->texto_noticia  . $pre_TEXT;
     		}
   			fclose($source);
		}
}
//////////////////////////////////////////////////////////////////////////////////////////

function busca_otra_nota($vector){
	$this->encuentra			= $vector[1];   // inicio
	$this->finaliza				= $vector[2];   //   fin
	$this->longitud_final		= strlen($this->finaliza);

}
//////////////////////////////////////////////////////////////////////////////////////////

function get_nota(){
		   $string_anterior				= array();
		   for($i=0; $i<$this->longitud_final; $i++){
		   	$string_anterior[$i]		= 0;
		   }
		   
		   $posicion_texto		 		= strpos($this->texto_noticia, $this->encuentra);
		   //echo $posicion_texto;
		   //echo "<br><br>";
		   $longuitud_encuenta			= strlen($this->encuentra);
		   $pos_noticia_texto			= $posicion_texto + $longuitud_encuenta;
		   $ciclo						= 0;
		   $i							= 0;
		   $temp2						= "";
		   $texto_nota2					= "";
		  
		  	while($ciclo == 0 ){   	
				$temp2						= "";
				$string_actual			= substr($this->texto_noticia, $pos_noticia_texto+$i, 1);     // bcdef

				for($j=$this->longitud_final-1; $j>=0; $j--){
		   			$temp2				= $temp2.$string_anterior[$j];
				}
					//echo $temp2;

					//echo "<br>";


				if(strcmp($temp2,$this->finaliza)==0){
					$ciclo				= 1;
					break;
				}else{
					for($j=1; $j<($this->longitud_final); $j++){
					   $string_anterior[$this->longitud_final-$j]		=  $string_anterior[$this->longitud_final-($j+1)];
					}

				    $string_anterior[0]		= $string_actual;
					$texto_nota2			= $texto_nota2.$string_actual;

					
				}
		   $i++;
		   
		    if($i==10000){
			  break;
			}
		   } 


		$texto_nota2		=showtextintags($texto_nota2);
	return($texto_nota2);
}
//////////////////////////////////////////////////////////////////////////////////////////

}

function buscasql_exp($link) {
	//1tabla, 2selec, 3campo, 4var, 5capo2,var2, 6campo3, 7var3
	 /*$passwordbd2				=	'hirsh';
	 $bd_name_funciones		=	'mantto_tecnico';*/
	 $numargs = func_num_args(); 
	 $arg_list = func_get_args(); 
	 $and="AND";
	 $var_string="";
	 
	 //ORIGINAL QUE DA ERROR $vec_rev = str_split($arg_list[0]);

	 $vec_rev = str_split($arg_list[0]);

	 if(strcmp($vec_rev[0],"-")==0){
	 $error=$arg_list[0];
	 $numargs=$numargs-1;
	 $ini=2;
	 $select=2;
	 $table=1;
	 $var_total=$numargs-3;
  
	 }else{
	  $error="ERROR EN BUSCASQL_EXP ".$arg_list[0];
	  $ini=1;
	  $var_total=$numargs-2;
	  $table=0;
	  $select=1;
	 }
  
		$total=$var_total/2;	 
	 
  if($numargs<=3){
  return(-1);
  }else if($numargs>=4){
	  $link = connectToDatabase();
  
		  //echo $bd_name_funciones;
	 $sql="SELECT ".$arg_list[$select]."
			 FROM ".$arg_list[$table]."
			 WHERE ";
   for($i=$ini; $i<$var_total; $i+=2){
   $var_string=$var_string." ".$arg_list[$i+1]."='".$arg_list[$i+2]."'";
	if($i<($var_total-2)){
	$var_string=$var_string." ".$and;
	}
	 
   }  
	$sql=$sql.$var_string;
   //echo $sql;
   //echo "<br><br>";
	$result = mysqli_query($link, $sql) or die ($error." ".$sql);
   $var_a = mysqli_num_rows($result);
   //echo "var_a ".$var_a."<br><br>"; 
	
  }
  
  if ($var_a == 0 ){
		  mysqli_free_result($result);
		 return false;
  }else{
		  
		  $result = mysqli_query($link, $sql) or die ($error." ".$sql);
		  $row = mysqli_fetch_assoc($result);
		   mysqli_free_result($result);
		  return($row);
  }
}
//////////////////////////////////////////////////////////////////////////////////////////

function buscasql_exp_multi($tabla, $campos, $campo_condicion, $valor_condicion) {
    require("config_mantto.php");
    $link = connectToDatabase($localname, $bduser, $passwordbd, $bd_name);

    $sql = "SELECT $campos FROM $tabla WHERE $campo_condicion = '$valor_condicion'";
    $result = mysqli_query($link, $sql) or die("Error en la consulta: " . $sql);

    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row; // Almacenar múltiples registros
    }
    mysqli_free_result($result);
    return $rows;
}
//////////////////////////////////////////////////////////////////////////////////////////

#[AllowDynamicProperties]

 class Formato_fecha
 {
  var $abvm = array('ENE', 'FEB', 'MAR', 'ABR', 'MAY', 'JUN', 'JUL', 'AGO', 'SEP', 'OCT', 'NOV', 'DIC');
    var $meses = array('ENERO', 'FEBRERO', 'MARZO', 'ABRIL', 'MAYO', 'JUNIO', 'JULIO', 'AGOSTO', 'SEPTIEMBRE', 'OCTUBRE', 'NOVIEMBRE', 'DICIEMBRE');
    var $dias_week = array('DOMINGO', 'LUNES', 'MARTES', 'MIERCOLES', 'JUEVES', 'VIERNES', 'SABADO');
    var $month_abr_eng = array('JAN', 'FEB', 'MAR', 'ABR', 'MAY', 'JUN', 'JUL', 'AGO', 'SEP', 'OCT', 'NOV', 'DIC');
    var $month_eng = array('JANUARY', 'FEBRUARY', 'MARCH', 'APRIL', 'MAY', 'JUNE', 'JULY', 'AUGUST', 'SEPTEMBER', 'OCTOBER', 'NOVEMBER', 'DECEMBER');
    var $dias_week_eng = array('SUNDAY', 'MONDAY', 'TUESDAY', 'WENDNESDAY', 'THURSDAY', 'FRIDAY', 'SATURDAY');

    var $selector;
    var $estilo;
    var $enabled;
    var $temp1;
    var $string_fecha;
    var $today;
    var $ano;
    var $mes;
    var $dia;
    var $wdia;
    var $temp2;
    var $temp3;
    var $space;

    var $numargs;
    var $arg_list;
    var $anofecha1;
    var $mesfecha1;
    var $diafecha1;
    var $operador;
    var $caps;
    var $vector_timestamp;
    var $hora;
    var $minutes;
    var $segundos;

//////////////////////////////////////////////////////////////////////////////////////////
 function setValues(){
  $this->numargs = func_num_args();
  $this->arg_list = func_get_args(); 
  
   for ($i = 0; $i < $this->numargs; $i++) { 
       $this->vector[$i]= $this->arg_list[$i] ; 
   } 
   
      // print_r($this->arg_list);
  // echo "<br><br>";

 }
//////////////////////////////////////////////////////////////////////////////////////////

function GetFecha(){
  //  print_r($this->vector);
  // echo "<br><br>";
   $this->temp1=$this->vector[0]-($this->vector[1]*3600);
  
   $this->today=getdate($this->temp1);
   $this->ano=$this->today["year"];
   $this->mes=$this->today["mon"]-1;
   $this->dia=$this->today["mday"];
   $this->wdia=$this->today["wday"];

   if($this->vector[2]==0){
     
	 $this->temp2=$this->dias_week[$this->wdia];
	 $this->temp2=strtolower($this->temp2);
	 $this->temp2=ucfirst($this->temp2);
	 $this->temp3=$this->meses[$this->mes];

	 $this->temp3=strtolower($this->temp3);
	 $this->temp3=ucfirst($this->temp3);

	 $this->string_fecha="".$this->temp2." ".$this->dia." de ".$this->temp3." - ".$this->ano;
   
   }else if($this->vector[2]==1){
      if($this->vector[3]==0){
	     $this->space="";
	  }else if($this->vector[3]==0){
	  	     $this->space=" ";

	  }
   
   }else if($this->vector[2]>=2){
   
   }

return $this->string_fecha;

}
//////////////////////////////////////////////////////////////////////////////////////////

function GetFecha_eng(){
   $this->temp1=$this->vector[0]-($this->vector[1]*3600);
   $this->today=getdate($this->temp1);
   $this->ano=$this->today["year"];
   $this->mes=$this->today["mon"]-1;
   $this->dia=$this->today["mday"];
   $this->wdia=$this->today["wday"];

   if($this->vector[2]==0){
     
	 $this->temp2=$this->dias_week_eng[$this->wdia];
	 $this->temp2=strtolower($this->temp2);
	 $this->temp2=ucfirst($this->temp2);
	 $this->temp3=$this->month_eng[$this->mes];

	 $this->temp3=strtolower($this->temp3);
	 $this->temp3=ucfirst($this->temp3);

	 $this->string_fecha="".$this->temp2.", ".$this->temp3." ".$this->dia.", ".$this->ano;
   
   }else if($this->vector[2]==1){
      if($this->vector[3]==0){
	     $this->space="";
	  }else if($this->vector[3]==0){
	  	     $this->space=" ";

	  }
   
   }else if($this->vector[2]>=2){
   
   }

return $this->string_fecha;

}
//////////////////////////////////////////////////////////////////////////////////////////

 }

function cont_dias($fecha1,$fecha2){
	$dias_cont=0;
 	$ano1 = strtok ($fecha1,"-");
    $mes1 = strtok ("-");
    $dia1 = strtok ("-");
    $ano1=$ano1+0;  
	$mes1=$mes1+0;
    $dia1=$dia1+0;  

	$ano2 = strtok ($fecha2,"-");
    $mes2 = strtok ("-");
    $dia2 = strtok ("-");
    $ano2=$ano2+0;  
	$mes2=$mes2+0;
    $dia2=$dia2+0;  
     
	 if($ano1==$ano2){
	 	if($mes2>$mes1){
	 		$dias_mes_actual=cal_days_in_month(0,$mes1,$ano1);
			$dias_cont=$dias_mes_actual-$dia1;
			$mes_c=$mes1+1;
			
			while($mes2>$mes_c){
			 $dias_mes_actual=cal_days_in_month(0,$mes_c,$ano1);
			 $dias_cont=$dias_cont+$dias_mes_actual;
			 $mes_c++;
			}
			$dias_cont=$dias_cont+$dia2;
			
	 	}else if($mes2==$mes1){
		 $dias_cont=$dia2-$dia1;
		}
	 }else if($ano2>$ano1){
			$dias_mes_actual=cal_days_in_month(0,$mes1,$ano1);
			$dias_cont=$dias_mes_actual-$dia1;
			$mes_c=$mes1+1;
			
			while(12>=$mes_c){
			 $dias_mes_actual=cal_days_in_month(0,$mes_c,$ano1);
			 $dias_cont=$dias_cont+$dias_mes_actual;
			 $mes_c++;
			}
			$ano_c=$ano1+1;
			while($ano2>$ano_c){
			$mes_c=1;
				while(12>=$mes_c){
			 	$dias_mes_actual=cal_days_in_month(0,$mes_c,$ano_c);
			 	$dias_cont=$dias_cont+$dias_mes_actual;
			 	$mes_c++;
				}
			 $ano_c++;
			}
	         
	$mes_c=1;
			while($mes2>$mes_c){
			 $dias_mes_actual=cal_days_in_month(0,$mes_c,$ano2);
			 $dias_cont=$dias_cont+$dias_mes_actual;
			 $mes_c++;
			}

			$dias_cont=$dias_cont+$dia2;
	 }
	return($dias_cont);
}
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function agrega_ceros($numero){
 $digitos				= 0;
 $digitos				= strlen($numero);

if($digitos == 1){
 if($numero<=9){
  $numero				=  "0".$numero;
}
}else{
 $numero				= $numero;
}

 return($numero);
}
//////////////////////////////////////////////////////////////////////////////////////////

class Hour_select{
  protected $hour_name;
  protected $minute_name;
  protected $second_name;
  protected $hour;
  protected $minute;
  protected $second;
  protected $bold;
  protected $enable;
  protected $numargs;
  protected $arg_list;
  protected $i;

//function setValues($dia,$dia_sel,$mes,$mes_sel,$ano,$ano_sel,$bold)
//////////////////////////////////////////////////////////////////////////////////////////
	public function __construct(){
	 $this->numargs = func_num_args(); 
  	 $this->arg_list = func_get_args(); 
	 	if($this->numargs==0){
	 	 // Its necesary to create settins
			$this->hour_name				=	"hour_1";				 
	 		$this->minute_name				=	"minute_1";				 
	 		$this->second_name				=	"second_1";				 
			$this->hour						=	date("H",strtotime("now"));				 
	 		$this->minute					=	date("i",strtotime("now"));				 
	 		$this->second					=	date("s",strtotime("now"));				 
	 	 	$this->bold						=	"YES";	
			$this->enable					=	"YES";	

	 	}else{
	     //  user
	 		$this->hour						=	$this->arg_list[0];				 
	 		$this->minute					=	$this->arg_list[2];			 
	 		$this->second					=	$this->arg_list[3];				 
			$this->hour_name				=	$this->arg_list[4];			 
	 		$this->minute_name				=	$this->arg_list[5];				 
	 		$this->second_name				=	$this->arg_list[6];			 
	 		$this->bold						=	$this->arg_list[7];			 
			$this->enable					=	$this->arg_list[8];				

	 	}
	}
//////////////////////////////////////////////////////////////////////////////////////////

function new_name($digit){
			$this->hour_name				=	"hour_".$digit;				 
	 		$this->minute_name				=	"minute_".$digit;				 
	 		$this->second_name				=	"second_".$digit;				 
}
//////////////////////////////////////////////////////////////////////////////////////////

function Draw_Hour()
 {
   if(strcmp($this->enable,"YES")==0){
    $sel_enable								=	"enable";
   }else{
    $sel_enable								=	"disable";
   }
   if(strcmp($this->bold,"YES")==0){
    $sel_bold								=	"style=\"font-weight:bold\"";
   }else{
    $sel_bold								=	"";
   }

   echo "<select name=\"$this->hour_name\" id=\"$this->hour_name\" ".$sel_enable." ".$sel_bold.">";
   echo "<option value='-1' selected>Hora</option>";
	 for($this->i=0; $this->i<=23; $this->i++){
				 $numero							=	agrega_ceros($this->i);

		if($this->i==$this->hour){
		   echo "<option value='".$this->i."' selected>".$numero."</option>";
		  }
		  else{
		   echo " <option value='".($this->i)."'>".($numero)."</option>";
		  }
	   }
  echo "</select>";

}
//////////////////////////////////////////////////////////////////////////////////////////

function Draw_Minute()
 {
   if(strcmp($this->enable,"YES")==0){
    $sel_enable								=	"enable";
   }else{
    $sel_enable								=	"disable";
   }
   if(strcmp($this->bold,"YES")==0){
    $sel_bold								=	"style=\"font-weight:bold\"";
   }else{
    $sel_bold								=	"";
   }

   echo "<select name=\"$this->minute_name\" id=\"$this->minute_name\" ".$sel_enable." ".$sel_bold.">";
   echo "<option value='-1' selected>minuto</option>";
	 for($this->i=0; $this->i<=59; $this->i++){
	 		   $numero							=	agrega_ceros($this->i);

		if($this->i==$this->minute){

		   echo "<option value='".$this->i."' selected>".$numero."</option>";
		  }
		  else{
		   echo " <option value='".($this->i)."'>".($numero)."</option>";
		  }
	   }
  echo "</select>";

}
//////////////////////////////////////////////////////////////////////////////////////////

function Draw_Second()
 {
   if(strcmp($this->enable,"YES")==0){
    $sel_enable								=	"enable";
   }else{
    $sel_enable								=	"disable";
   }
   if(strcmp($this->bold,"YES")==0){
    $sel_bold								=	"style=\"font-weight:bold\"";
   }else{
    $sel_bold								=	"";
   }

   echo "<select name=\"$this->second_name\" id=\"$this->second_name\" ".$sel_enable." ".$sel_bold.">";
   echo "<option value='-1' selected>second</option>";
	 for($this->i=0; $this->i<=59; $this->i++){
		
		if($this->i==$this->second){
		   echo "<option value='".$this->i."' selected>".$this->i."</option>";
		  }
		  else{
		   echo " <option value='".($this->i)."'>".($this->i)."</option>";
		  }
	   }
  echo "</select>";

}
//////////////////////////////////////////////////////////////////////////////////////////

}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

class Fecha_Select{
  protected $dia;
  protected $mes;
  protected $ano;
  protected $dia_sel;
  protected $mes_sel;
  protected $ano_sel;
  protected $bold;
  protected $i;
  protected $mescal=array(1=>'Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre');
  protected $anoact;
  protected $min_ano;
  protected $max_ano;
  protected $numargs;
  protected $arg_list;
  protected $sel_enable;

//////////////////////////////////////////////////////////////////////////////////////////
function Fecha_Select(){   ///   constructor
	$this->dia="d";
	$this->dia_sel=23;
	$this->mes="m";
	//$this->mes=$this->mes+0;
	$this->mes_sel=2;
	$this->ano="a";
	$this->ano_sel=2005;
	$this->bold="";
}
//////////////////////////////////////////////////////////////////////////////////////////

function setValues($dia,$dia_sel,$mes,$mes_sel,$ano,$ano_sel,$bold)
 {
	$this->dia=$dia;
	$this->dia_sel=$dia_sel;
	$this->mes=$mes;
	$this->mes_sel=$mes_sel;
	$this->ano=$ano;
	$this->ano_sel=$ano_sel;
	$this->SetAnoVal(15,5);
	if($bold==1){
	  $this->bold="style=\"font-weight:bold\"";
	}else{
	  $this->bold="";
	}
 }
//////////////////////////////////////////////////////////////////////////////////////////

function SetAnoVal($ano_min, $ano_max)
{
$this->min_ano=$this->ano_sel-$ano_min;
$this->max_ano=$this->ano_sel+$ano_max;
} 
//////////////////////////////////////////////////////////////////////////////////////////

function DrawDia()
 {
   $this->numargs = func_num_args(); 
   $this->arg_list = func_get_args(); 
   if($this->numargs==1){
    $this->sel_enable="disabled";
   }else{
    $this->sel_enable="";
   }
   
   echo "<select name=\"$this->dia\" id=\"$this->dia\" ".$this->sel_enable." ".$this->bold.">";
   echo "<option value='0' selected>Dia</option>";
	 for($this->i=1; $this->i<=31; $this->i++){
		if($this->i==$this->dia_sel){
		   echo "<option value='".$this->i."' selected>".$this->i."</option>";
		  }
		  else{
		   echo " <option value='".($this->i)."'>".($this->i)."</option>";
		  }
	   }
  echo "</select>";
  unset($this->sel_enable);
  unset($this->numargs);
 }
//////////////////////////////////////////////////////////////////////////////////////////

 function DrawMes()
 {
    $this->numargs = func_num_args(); 
   $this->arg_list = func_get_args(); 
   if($this->numargs==1){
    $this->sel_enable="disabled";
   }else{
       $this->sel_enable="";
   }
 
   echo "<select name=\"$this->mes\" ".$this->sel_enable." id=\"$this->mes\" ".$this->bold.">";
   echo "<option value='0' selected>Mes</option>";
	 for($this->i=1; $this->i<=12; $this->i++){
		if($this->i==$this->mes_sel){
		   echo "<option value='".$this->i."' selected>".$this->mescal[$this->i]."</option>";
		  }
		  else{
		   echo " <option value='".$this->i."'>".$this->mescal[$this->i]."</option>";
		  }
	   }
  echo "</select>";
  unset($this->sel_enable);
  unset($this->numargs);
 }
//////////////////////////////////////////////////////////////////////////////////////////\

 function DrawAno()
 {
   $this->numargs = func_num_args(); 
   $this->arg_list = func_get_args(); 
   if($this->numargs==1){
    $this->sel_enable="disabled";
   }else{
       $this->sel_enable="";
   }
   echo "<select name=\"$this->ano\" ".$this->sel_enable." id=\"$this->ano\" ".$this->bold.">";
   echo "<option value='0' selected>Ano</option>";
	 for($this->i=$this->min_ano; $this->i<=$this->max_ano; $this->i++){
		
		if($this->i==$this->ano_sel){
		   echo "<option value='".$this->i."' selected>".$this->i."</option>";
		  }
		  else{
		   echo " <option value='".$this->i."'>".$this->i."</option>";
		  }
	   }
  echo "</select>";
  unset($this->sel_enable);
  unset($this->numargs);
 }
//////////////////////////////////////////////////////////////////////////////////////////

 }

//////////////////////////////////////////////////////////////////////////////////////////
 function getmicrotime()
{
  list($usec, $sec) = explode(" ",microtime());
   return ((float)$usec + (float)$sec);
}
//////////////////////////////////////////////////////////////////////////////////////////
 
 function corrige_numero($numero){
 $digitos				= 0;
 $digitos				= strlen($numero);

if($digitos == 1){
 if($numero<=9){
  $numero				=  "0".$numero;
}
}else{
 $numero				= $numero;
}

 return($numero);
}
//////////////////////////////////////////////////////////////////////////////////////////

 class copia_archivos{
 public $datos   			= array();
 public $path_origen		= "";
 public $path_destino		= "";
 public $nombre_dia			= "";
 public $subfolder			= "";
 public $fecha				= 0;

//////////////////////////////////////////////////////////////////////////////////////////
 public function __construct($path_origen,$path_destino,$crea_dir,$subfolder){
 $this->path_origen    	= $path_origen;
 $this->path_destino    = $path_destino;
 $this->subfolder		= $subfolder;
 $this->fecha			=  date("Y-m-d",strtotime("now"));

  if($crea_dir ==1){
    // Crear directorios
	$this->crea_folders($path_destino);
  }else{
  	$this->crea_subfolders($path_destino,$this->subfolder);
  }
 }
//////////////////////////////////////////////////////////////////////////////////////////

 function crea_folders($path){
 	$fecha1					= date("Y-m-d",strtotime("now"));
 	$ano1 					= strtok ($fecha1,"-");
    $mes1 					= strtok ("-");
    $dia1 					= strtok ("-");
    $ano1					= $ano1+0;  
	$mes1					= $mes1+0;
    $dia1					= $dia1+0;  
	$mes1					=  corrige_numero($mes1);
  	$dia1					=  corrige_numero($dia1);
	$temp_vec				= str_split($ano1,2);
	$this->nombre_dia		= "Respaldo del ".$dia1.$mes1.$temp_vec[1];
	$temp_path				= $this->path_destino."\\".$this->nombre_dia;
    $succed_dir				= mkdir($temp_path);
	$this->path_destino		= $temp_path;
   if($succed_dir == TRUE){
 // todo esta bien si no entonces algo esta mal
	
	}else{
	
	}
	
}
//////////////////////////////////////////////////////////////////////////////////////////

 function crea_subfolders($path,$nombre){
 
	$temp_path				= $path."\\".$nombre;
    $succed_dir				= mkdir($temp_path);
	$this->path_destino		= $temp_path;
   if($succed_dir == TRUE){
 
 	}
 }
//////////////////////////////////////////////////////////////////////////////////////////

  function copia(){
    $d 						= dir($this->path_origen);

	echo "Handle: " . $d->handle . "<BR><BR>";
	echo "Path: " . $d->path . "<BR><BR>";
	
		while (false !== ($entry = $d->read())) {
  			echo "enty: ".$entry."<BR><BR>";
			
			if(is_dir($d->path."\\".$entry) == TRUE){
				if($entry != '.' & $entry!='..'){
					$file_pieces		=  0;
					$destino			= $this->path_destino;
					$origen				= $d->path."\\".$entry;
					$pos				= 0;
					
					/*$
					echo "2 pieces: ".$file_pieces."<BR><BR>";
					if($file_pieces ==2){
					
					    $pos2 			= strrpos($vector_filename[0], "~");
						//$pos 			= strrpos($vector_filename[0], "~");
						if ($pos2 === false){*/
   						$obj2			= new  copia_archivos($origen,$destino,$pos,$entry);
						$obj2->copia();
						unset($obj2);
						//}
						
					//}
					echo "<br><br>";
					echo "PASO AQUI";
					echo "<br><br>";
           		}
			}else{
				if($entry != '.' & $entry!='..'){
				 	// como esta el archivo
					$vector_filename	= explode(".",$entry);
					//print_r($vector_filename);
					//echo "<BR><BR>";
					$file_pieces		= count($vector_filename);
					//echo "2 pieces: ".$file_pieces."<BR><BR>";
					if($file_pieces ==2){
					    $pos2 			= strrpos($vector_filename[0], "~");
						$extension_archivo			= strtoupper($vector_filename[1]);
						
						if(strcmp($extension_archivo, "HTM")==0  || 
						   strcmp($extension_archivo, "JPG")==0  ||
						   strcmp($extension_archivo, "BMP")==0  ||
						   strcmp($extension_archivo, "TIF")==0  ||
						   strcmp($extension_archivo, "DB")==0   ||
						   strcmp($extension_archivo, "TMP")==0  ||
						   strcmp($extension_archivo, "WAV")==0  ||
						   strcmp($extension_archivo, "LNK")==0  ||
						    //strcmp($extension_archivo, "PDF")==0  ||
						   strcmp($extension_archivo, "MP3")==0){
						  // do nothing
						
						}else{
							if ($pos2 === false){
							// archivos ke no cambian
								$vector_archivo						=	stat($d->path."\\".$entry);
								//$today
							
							/*$sql_archivo_stat						=  buscasql_exp("backup_hirsh","*","nombre",$entry,"path",$d->path);
							// ya esta
							// es igual
							// no es igual
							if($sql_archivo_stat == 0){
							// no se encontro
							
							}else{
							// se encontro
							}			
							$sql		=  "INSERT INTO backup_hirsh(id,nombre,path,size,date)
            			    				VALUES (null,'".$entry."','".$d->path."','".$vector_archivo[7]."','".$this->fecha."')";
							$result 	= mysql_query($sql) or die ("Invalid query insert_maestro_sc".$sql);
							*/
											
							if (!copy($d->path."\\".$entry, $this->path_destino."\\".$entry))
							{
				   				// Si falla al copiar guardalo en una base de datos y al terminar copialo<br>
				    			echo "<br><br>";
								echo "BASE DE DATOS ...\n";   
							} // Copy
							
							}
							}
						}
				}  // . ..
			}   // dir			
		}   //while
		$d->close();
		return($this->fecha);
    } // function
//////////////////////////////////////////////////////////////////////////////////////////
} //class
	//$fecha_maxc= new Fechas_formato;
	//$fecha_movc->setValues($row_mov['fecha'],"/",2);
//$fecha_movc->getFecha()

 class Fechas_formato
 {
  var $sstring;
  var $mesfecha1;
  var $abvm=array('ENE','FEB','MAR','ABR','MAY','JUN','JUL','AGO','SEP','OCT','NOV','DIC');
  var $dias_week=array('DOMINGO','LUNES','MARTES','MIERCOLES','JUEVES','VIERNES','SABADO');
  var $operador;
  var $caps; // 1=MAYUSCULAS, 2=Mayuscula, 3=minusculas
  var $string_temp;
  var $dia_semana;
  var $string_temp2;
  var $vector_timestamp;
  var $hora;
  var $minutes;
  var $segundos;
  
  var $numargs;
  var $arg_list;
  var $anofecha1;
  var $diafecha1;
  
//////////////////////////////////////////////////////////////////////////////////////////  
 function setValues()
 {
    $this->numargs 							= func_num_args(); 
    $this->arg_list 						= func_get_args(); 

	if($this->numargs==1){
//		20   08  06   02  17   16  20
		$this->operador						= "/";
		$this->vector_timestamp 			= str_split($this->arg_list[0],2);

		$this->anofecha1 					= $this->vector_timestamp[0].$this->vector_timestamp[1];
    	$this->mesfecha1 					= $this->vector_timestamp[2];
    	$this->diafecha1 					= $this->vector_timestamp[3];
    	$this->hora 						= $this->vector_timestamp[4];
    	$this->minutes 						= $this->vector_timestamp[5];
    	$this->segundos	 					= $this->vector_timestamp[6];
		$this->caps							= 1;
//20 08 06 03 11 39 07
	}else{
 		$this->anofecha1 					= strtok ($this->arg_list[0],"-");
    	$this->mesfecha1 					= strtok ("-");
    	$this->diafecha1 					= strtok ("-");

	if($this->numargs>=2){
	
	 $this->operador=$this->arg_list[1];
	}else{
	 $this->operador="-";
	}
	if($this->numargs==3){
	 $this->caps=$this->arg_list[2];
	}else{
	 $this->caps=1;
	}
	/*if($this->diafecha1<10){
	 $this->diafecha1="0".$this->diafecha1;
	}*/
    }
 }
//////////////////////////////////////////////////////////////////////////////////////////
 
function getFecha()
{
    
	if($this->diafecha1!=0 & $this->mesfecha1!=0 & $this->anofecha1!=0000){
	 $this->mesfecha1=$this->mesfecha1-1;
   	if($this->caps==1){
		
		if($this->numargs==1){
  			$this->sstring="".$this->diafecha1."".$this->operador."".$this->abvm[$this->mesfecha1]."".$this->operador."".$this->anofecha1." 
			".$this->hora.":".$this->minutes.":".$this->segundos;

		}else{
			$this->sstring="".$this->diafecha1."".$this->operador."".$this->abvm[$this->mesfecha1]."".$this->operador."".$this->anofecha1;
		}
     }else if($this->caps==2){
     	$this->string_temp=strtolower($this->abvm[$this->mesfecha1]);
		$this->string_temp=ucfirst($this->string_temp);
		$this->sstring="".$this->diafecha1."".$this->operador."".$this->string_temp."".$this->operador."".$this->anofecha1;
         }else if($this->caps==3){
     	$this->string_temp=strtolower($this->abvm[$this->mesfecha1]);
		$this->sstring="".$this->diafecha1."".$this->operador."".$this->string_temp."".$this->operador."".$this->anofecha1;

          }
	}else{
	
	$this->sstring="S/LIM";
	}
   return  $this->sstring;
 }
//////////////////////////////////////////////////////////////////////////////////////////
 
 function getFechaweek()
{
    $this->dia_semana= date("w",strtotime ($this->arg_list[0]));
    $this->mesfecha1=$this->mesfecha1-1;
   	if($this->caps==1){
  $this->sstring="".$this->dias_week[$this->dia_semana]." ".$this->diafecha1."".$this->operador."".$this->abvm[$this->mesfecha1]."".$this->operador."".$this->anofecha1;
     }else if($this->caps==2){
	    $this->string_temp2=strtolower($this->dias_week[$this->dia_semana]);
		$this->string_temp2=ucfirst($this->string_temp2);

	 
     	$this->string_temp=strtolower($this->abvm[$this->mesfecha1]);
		$this->string_temp=ucfirst($this->string_temp);
		$this->sstring="".$this->string_temp2." ".$this->diafecha1."".$this->operador."".$this->string_temp."".$this->operador."".$this->anofecha1;
         }else if($this->caps==3){
     	$this->string_temp=strtolower($this->abvm[$this->mesfecha1]);
		$this->string_temp2=strtolower($this->dias_week[$this->dia_semana]);

		$this->sstring="".$this->string_temp2." ".$this->diafecha1."".$this->operador."".$this->string_temp."".$this->operador."".$this->anofecha1;

          }
   return  $this->sstring;
 }
//////////////////////////////////////////////////////////////////////////////////////////
 } 
  
 function suma_dias($fecha1,$dias)
{
	$dias_cont=0;
 	$ano1 = strtok ($fecha1,"-");
    $mes1 = strtok ("-");
    $dia1 = strtok ("-");
    $ano1=$ano1+0;  
	$mes1=$mes1+0;
    $dia1=$dia1+0;  

	$dias_mes_actual=cal_days_in_month(0,$mes1,$ano1);
	$dias_efec=$dias_mes_actual-$dias;

	if($dias>0){
			for($i=1; $i<=$dias; $i++){
		$dia1++;
	
			if($dia1>$dias_mes_actual){
			$dia1=1;
			$mes1++;
				if($mes1==13){
				$ano1++;
				$mes1=1;
				}
			$dias_mes_actual=cal_days_in_month(0,$mes1,$ano1);
			}
		}
		
		if($mes1<10){
		  $mes1="0".$mes1;
		}
		
		if($dia1<9){
		 $dia1="0".$dia1;

		}
		
	$fechafin="".$ano1."-".$mes1."-".$dia1;
	
	}else if($dias<0){
			for($i=-1; $i>=$dias; $i--){
		$dia1--;
	
			if($dia1<1){
			$mes1--;
			
				if($mes1==0){
				$ano1--;
				$mes1=12;
				$dias_mes_actual=cal_days_in_month(0,$mes1,$ano1);
				$dia1=$dias_mes_actual;
				}
				else{
				$dias_mes_actual=cal_days_in_month(0,$mes1,$ano1);
				$dia1=$dias_mes_actual;
				}
			$dias_mes_actual=cal_days_in_month(0,$mes1,$ano1);
			}
		}
	
			if($mes1<10){
		  $mes1="0".$mes1;
		}
		
		if($dia1<9){
		 $dia1="0".$dia1;

		}

	
	$fechafin="".$ano1."-".$mes1."-".$dia1;
	}else if($dias==0){
			$fechafin		=	$fecha1;
	}

return($fechafin);
}
//////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//  																																		//
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 function compara_horas($hora1,$hora2){
    //Compara si hora 1 >2 = 1
    //1=2 = 0
    // 1<2 =-1
 	//6:00:00
    //0, 1, 2
	$result										=  -5;
	$vector_hora1								=	explode(":",$hora1);
 	$vector_hora2								=	explode(":",$hora2);
   // print_r($vector_hora1);   
    $horas_1									=	$vector_hora1[0] + 0;
	$min_1										=   $vector_hora1[1] + 0;
	$seg_1										=   $vector_hora1[2] + 0;
    $horas_2									=	$vector_hora2[0] + 0;
	$min_2										=   $vector_hora2[1] + 0;
	$seg_2										=   $vector_hora2[2] + 0;
  // compara horas, luego compara minutos si son iguales y finalmente segundos
   if($horas_1 > $horas_2){
  		$result									=	1;
    }else if($horas_1 == $horas_2 ){
	  if($min_1 > $min_2){
	    $result									=   1;
	  }else if($min_1 == $min_2){
	  	if($seg_1 > $seg_2){
		 $result								 =	1;
		}else if ($seg_1 == $seg_2){
		 $result								 =	0;
		}else if ($seg_1 < $seg_2){
		 $result								=	-1;	
		
		}
	  }else if($min_1 < $min_2){
	    $result									=	-1;
	  }
	
	}else if($horas_1 < $horas_2){
	    $result									=  -1;
	}
	
	return($result); 
 }
//////////////////////////////////////////////////////////////////////////////////////////

 function cuenta_horas($link,$shift)
 {
 		$cont_horas								=   0;
 		$time									=	date("H:i:s",strtotime("now"));
		$today									=	date("Y-m-d",strtotime("now"));
		$yesterday								= 	date("Y-m-d",strtotime("yesterday"));
		// para captura d produccion checar el turno
		// echo "hola";
		$vector_produccion						=	revisa_horas($link,$time,$today,$shift);		
		// Recibo las horas de captura
		$temp_compara							=	compara_horas($time,"06:20:00");
		if($temp_compara == -1){
			$vec_ini							=   explode("-",$yesterday);
		}else{
			$vec_ini							=   explode("-",$today);
		}
		
		//print_r($vector_produccion);
				//echo "<br><br>t_now: ".$time;
			//	echo "<br><br>";
		$entrada								=   explode(":",$vector_produccion[1]);
		$t_now									=	explode(":",$time);
		
		$vec_today								=   explode("-",$today);
 
 		if(strcmp($vector_produccion[0],"CCD")==0 || strcmp($vector_produccion[0],"CCB")==0){
		   //echo "hola";
			$tiempo_ini							=	mktime($entrada[0],$entrada[1],$entrada[2],$vec_ini[1],$vec_ini[2],$vec_ini[0]);
			$tiempo_now							=	mktime($t_now[0],$t_now[1],$t_now[2],$vec_today[1],$vec_today[2],$vec_today[0]);
			//echo "timpo ini ".$tiempo_ini."<br>";
			//echo "timpo now ".$tiempo_now."<br>";
			if($tiempo_now > $tiempo_ini){
			// echo "tiempo_now es mayor ke el inicio";
			  $tiempo_temp						=  $tiempo_ini;
			// echo $tiempo_now;
			 // echo "<br>";
			  //echo "ini".$tiempo_ini;
			  $horas							=	60*60;
			  $tiempo_temp						=	$tiempo_temp +  $horas;
			  $cont_horas						=	0;
			// Ciclo para contar las horas ke hay entre la hora de inicio y la hora actual
			  while($tiempo_temp < $tiempo_now){
			/*$sql_defects_qc					=  "SELECT * FROM qc_produccion
												WHERE  shift='".$vector_produccion[0]."' AND date='".$date."'
		   	$result_defects				 	= 	mysql_query($sql_defects_qc) or die ("Invalid query Movimientos");
			$num_rows 						=  mysql_num_rows($result_defects);
			return($num_rows);
}
*/
			  	$cont_horas++;
			  	$horas							=	60*60;
			 	$tiempo_temp					=	$tiempo_temp +  $horas;
			  }			

			 }
			 }else{
			 
			 $tiempo_ini							=	mktime($entrada[0],$entrada[1],$entrada[2],$vec_today[1],$vec_today[2],$vec_today[0]);
			$tiempo_now							=	mktime($t_now[0],$t_now[1],$t_now[2],$vec_today[1],$vec_today[2],$vec_today[0]);
			//echo "timpo now ".$tiempo_now."<br>";
			if($tiempo_now > $tiempo_ini){
			  $tiempo_temp						=  $tiempo_ini;
			  //echo $tiempo_now;
			  //echo "<br>";
			  //echo $tiempo_ini;
			  $horas							=	60*60;
			  $tiempo_temp						=	$tiempo_temp +  $horas;
			  $cont_horas						=	0;
			// Ciclo para contar las horas ke hay entre la hora de inicio y la hora actual
			  while($tiempo_temp < $tiempo_now){
			  	$cont_horas++;
			  	$horas							=	60*60;
			 	$tiempo_temp					=	$tiempo_temp +  $horas;
			  }			
			 }

 			}

	return($cont_horas); 
 }
//////////////////////////////////////////////////////////////////////////////////////////
 
 class file_check2{
 protected $nombre_origen;
 protected $origen;
 protected $error;
 protected $size;
 protected $extencion;
 protected $destino;
 protected $producto;

//////////////////////////////////////////////////////////////////////////////////////////
function file_check2($vector){
 $this->nombre_origen				=  $vector['name'];
 $this->origen						=  $vector['tmp_name'];
 $this->error						=  $vector['error'];
 $this->size						=  $vector['size'];
 $temp								=  explode(".",$this->nombre_origen);
 $this->extencion					=  $temp[1];
 $this->destino						=  "C:\\wwwserver\\SH\\uploads\\";
}
//////////////////////////////////////////////////////////////////////////////////////////

function error_check(){
 $vector_error[0]=0; // error
 $destino=$this->destino.$this->nombre_origen;
 if($this->error==1){
  $vector_error[0]=1;
 }
 if($this->extencion=='txt' ||
    $this->extencion=='38'  || 
	$this->extencion=='43'  ||
    $this->extencion=='csv' ){
  $vector_error[1]=0;
 }else{
  $vector_error[1]=1;
 }
 if($this->size==0){
 //echo $this->size;
  $vector_error[2]=1;
 }else{
  $vector_error[2]=0;
 }
 if (file_exists($destino)){
  $vector_error[3]=1;
 }else{
  $vector_error[3]=0;
 }
 $vector_error[4]=0;
 
 return($vector_error);
}
//////////////////////////////////////////////////////////////////////////////////////////

function move_file($link){
 $dest="C:\\wwwserver\\SH\\uploads\\".$this->nombre_origen;
 $vec=$this->error_check();
 $free_er=0;

 for($i=0; $i<=3; $i++){
   if($vec[$i]==1){
     $free_er++;
   }
  }

if($free_er==0){
  if ( move_uploaded_file( $this->origen, $dest ) ) { 

 if(strcmp($this->extencion,"txt")==0){
    $this->importa_txt($link);  
   }

  return($vec);
    }else{
	  $vec[4]=1;
	  return($vec);
	} 
 }else{
   return($vec);
 }

}
//////////////////////////////////////////////////////////////////////////////////////////

function importa_txt($link){
   $dest						=  "C:\\\\wwwserver\\\\SH\\\\uploads\\\\".$this->nombre_origen;
	
  $sql_tempt					=  "DROP TEMPORARY TABLE IF EXISTS dirty_temp4";
  $result_temp 					=  mysqli_query($link, $sql_tempt) or die ("Invalid Query DROP TEMP43");
//TEMPORARY
  $sql_temp						=  "CREATE TEMPORARY  TABLE dirty_temp4 (
  			  						renglon varchar(250) NOT NULL default '',
  			  						UNIQUE KEY renglon (`renglon`))";
  $result_temp 					=  mysqli_query($link, $sql_temp) or die ("Invalid query CREATE TEMP43");

  $sql_load 					=  "LOAD DATA INFILE '".$dest."' INTO TABLE dirty_temp4
               						LINES TERMINATED BY '\\n'";
  $result1 						=  mysqli_query($link, $sql_load);

  $sql_dirty					=  "SELECT * FROM
             						dirty_temp4";
  $result_d 					=  mysqli_query($link, $sql_dirty) or die ("Invalid query Agrega");
  $ajuste						= 0;

while ($row_d = mysqli_fetch_assoc($result_d)){



  $vec_dirty					=	explode(",",$row_d['renglon']);
// 0 - 4 
// 0 numero de boton
// 1 nombre del boton
// 2 fecha y hora
// 3 nombre del lector recorrido
// 4 numero de lector
$vec_dirty[0]					=  trim($vec_dirty[0]);
$vec_dirty[1]					=  trim($vec_dirty[1]);
$vec_dirty[2]					=  trim($vec_dirty[2]);
$vec_dirty[3]					=  trim($vec_dirty[3]);
$vec_dirty[4]					=  trim($vec_dirty[4]);

   $row_prod					=  buscasql_exp("sh_bottom_name","*","id_botton",$vec_dirty[0]);
//$periodo=trim($vec_dirty[4]);

	if($row_prod == 0){
		$sql_bottom 				=  "INSERT INTO sh_bottom_name(id_botton,name)
			 							VALUES ('".trim($vec_dirty[0])."','".trim($vec_dirty[1])."')";
		$result 					= mysqli_query($link, $sql_bottom) or die ("Invalid query importa_txt ".$sql_bottom);
	}else{
		if(strcmp($vec_dirty[1],$row_prod['name'])!=0){
			$sql_update 			= 'UPDATE sh_bottom_name
       			   						SET name="'.$vec_dirty[1].'"
	    		   						WHERE id_botton='.$vec_dirty[0];
           	$result 				= mysqli_query($link, $sql_update) or die ("Invalid query Modifica");  

	
		}
	}



   $row_read					=  buscasql_exp("sh_reader_name","*","id_lector",$vec_dirty[4]);

	if($row_read == 0){
		$sql_bottom 				=  "INSERT INTO sh_reader_name(id_lector,name)
			 							VALUES ('".$vec_dirty[4]."','".$vec_dirty[3]."')";
		$result 					= mysqli_query($link, $sql_bottom) or die ("Invalid query importa_txt ".$sql_bottom);
	}else{
		if(strcmp($vec_dirty[3],$row_read['name'])!=0){
			$sql_update 			= 'UPDATE sh_reader_name
       			   						SET name="'.$vec_dirty[3].'"
	    		   						WHERE id_lector='.$vec_dirty[4];
           	$result 				= mysqli_query($link, $sql_update) or die ("Invalid query Modifica");  

	
		}
	}

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 // 19/5/2008 11:34:12
// 2 fecha y hora
  $vec_timestamp					=	explode(" ",$vec_dirty[2]);
// 0  19/5/2008
// 1  11:34:12
  $vec_fecha						=	explode("/",$vec_timestamp[0]);
  $dia								=	corrige_numero($vec_fecha[0]);
  $mes								=	corrige_numero($vec_fecha[1]);
  $anio								=   $vec_fecha[2];
  $vec_hora							=	explode(":",$vec_timestamp[1]);
  $time_stamp						=  $anio.$mes.$dia.$vec_hora[0].$vec_hora[1].$vec_hora[2];
  $row_daily							=  buscasql_exp("sh_daily_read","*","id_control",$time_stamp);
	
	if($row_daily == 0){
		$sql_bottom 				=  "INSERT INTO sh_daily_read(id_control,id_boton,timestamp,reader_name,id_reader)
			 							VALUES (null,'".$vec_dirty[0]."','".$time_stamp."','".$vec_dirty[3]."','".$vec_dirty[4]."')";
		$result 					= mysqli_query($link, $sql_bottom) or die ("Invalid query importa_txt ".$sql_bottom);
	}
  }
 }
//////////////////////////////////////////////////////////////////////////////////////////
}

//////////////////////////////////////////////////////////////////////////////////////////
function proxima_impresion2($id_reporte,$FECHA_ACTUAL){
// numero de reporte
	$row_reporte		= buscasql_exp("reportes_main","*","id_reporte",$id_reporte);
	$row_periodo		= buscasql_exp("periodos","*","id",$row_reporte['id_periodo']);
	$FECHA_STAR			= fecha_inicio_anio(2009);
	 $fecha_inicio	= $row_reporte['fecha_mantto'];

	if($row_periodo['id']==1 || $row_periodo['id']==2){  //Diario y Semanal
		// Impresion este viernes
		// no se necesita checar fecha de mantto

		$dia_semana		= date("w",strtotime ("now"));
	
	if($dia_semana <= 5){
		//Este Viernes
			$dias_antes_viernes = 5- $dia_semana;
			$fecha_viernes		= suma_dias($FECHA_ACTUAL,$dias_antes_viernes);
		}else{
		//Proximo Viernes
			$fecha_viernes		= suma_dias($FECHA_ACTUAL,6);
		}	
	}
	else if($row_periodo['id']==9)  //Quincenal
	{  // Una semana si otra no
	   // Fecha de inicio y semana
	    $fecha_inicio	= $row_reporte['fecha_mantto'];
	   	$date_diff 		= ceil(abs(strtotime($fecha_inicio)-strtotime($FECHA_ACTUAL)) / 86400);
	   	$semanas		= ceil($date_diff/7);
		$dia_semana		= date("w",strtotime ("now"));
		//valida menor ke cero todavia no empieza
		
		if($semanas < 0){
		// La semana todavia no llega
		$fecha_viernes	= $row_reporte['fecha_mantto'];
		
		}
		else
		{
		$semana_poi		=	semana_par_impar($semanas);
		if($semana_poi == 1){   //Semana par
		// Se imprimira la proxima semana
			$dias_antes_viernes = 6 - $dia_semana;
			$proximo_viernes	= 6 + $dias_antes_viernes;
			$fecha_viernes		= suma_dias($FECHA_ACTUAL,$proximo_viernes);

		}else{
		//Se debe imprimir esta semana
			$dias_antes_viernes = 5- $dia_semana;
			$fecha_viernes		= suma_dias($FECHA_ACTUAL,$dias_antes_viernes);
		}
	}
	}
	else if($row_periodo['id']==3 || $row_periodo['id']==6 || $row_periodo['id']==7 || $row_periodo['id']==8)  //Mensual escalonado
	{  // Mensual escalonado
	  
	    $fecha_inicio	= $row_reporte['fecha_mantto'];
	   	$date_diff 		= ceil(abs(strtotime($fecha_inicio)-strtotime($FECHA_ACTUAL)) / 86400);
	   	$semanas		= ceil($date_diff/7);
		$dia_semana		= date("w",strtotime ("now"));

		if($semanas < 0){
			// Si el reporte todavia no se debe de imprimir
			$fecha_viernes	= $row_reporte['fecha_mantto'];
		}
		else
		{
			$date_diff 		= ceil(abs(strtotime($FECHA_STAR)-strtotime($FECHA_ACTUAL)) / 86400);
	   		$semanas		= ceil($date_diff/7);
			$sem		= $semanas / 4;
			$temp		= floor($sem);
			$temp2		= ($sem - $temp)*100;
			if($temp2==0){
				$temp3		=1;
			}else if($temp2==25){
				$temp3		=2;
			}else if($temp2==50){
				$temp3		=3;
			}else if($temp2==75){
				$temp3		=4;
			}

			if($row_periodo['id']==3 & $temp2 == 75){ // Si la semana es 75 se imprime este viernes
			 // semana 1
			    $dias_antes_viernes = 5- $dia_semana;
				$fecha_viernes		= suma_dias($FECHA_ACTUAL,$dias_antes_viernes);
			}
			else if ($row_periodo['id']==6 & $temp2 == 0)
			{
			    $dias_antes_viernes = 5- $dia_semana;
				$fecha_viernes		= suma_dias($FECHA_ACTUAL,$dias_antes_viernes);
			}
			else if ($row_periodo['id']==7 & $temp2 == 25)
			{
			    $dias_antes_viernes = 5- $dia_semana;
				$fecha_viernes		= suma_dias($FECHA_ACTUAL,$dias_antes_viernes);
			}
			else if ($row_periodo['id']==8 & $temp2 == 50)
			{
			    $dias_antes_viernes = 5- $dia_semana;
				$fecha_viernes		= suma_dias($FECHA_ACTUAL,$dias_antes_viernes);
			}
			else
			{
			 
			 $i = $temp3;
			  if($row_periodo['id']==3){
			    $temp3	= 4;
			  }else if($row_periodo['id']==6){
			  $temp3	= 1;
			  }else if($row_periodo['id']==7){
			  $temp3	= 2;
			  }else if($row_periodo['id']==8){
			  $temp3	= 3;
			  }
				$j = 0;

				do{								
   				 $i++;
				 $j++;
					if($i >=5){
				  	$i =1;
					}
				 if($j>=4){
				   break;
				 }
				}while($temp3 != $i);

			    $dias_antes_viernes = 5- $dia_semana;
				$tem_dias			= ($j*7) +  $dias_antes_viernes;
				$fecha_viernes		= suma_dias($FECHA_ACTUAL,$tem_dias);
			}
		}
	}
	else if($row_periodo['id']==10)  //Bi Mestral
	{  
		// Bimestral
		$fecha_inicio	= $row_reporte['fecha_mantto'];
	   	$date_diff 		= ceil(abs(strtotime($fecha_inicio)-strtotime($FECHA_ACTUAL)) / 86400);
	   	$semanas		= ceil($date_diff/7);
		$dia_semana		= date("w",strtotime ("now"));

		if($semanas < 0){
			// Si el reporte todavia no se debe de imprimir
			$fecha_viernes	= $row_reporte['fecha_mantto'];
		}
		else
		{  // Se debe de imprimir 1 mes si otro mes no
		   // Se toma como base la fecha de inicio????
		   // o la fecha de inicio natural // meses impar
		   // se imprime siempre que el mes sea par y .75
			$date_diff 		= ceil(abs(strtotime($fecha_inicio)-strtotime($FECHA_ACTUAL)) / 86400);
	   		$semanas		= ceil($date_diff/7);
			$sem			= $semanas / 4;
			$revision_mes	= floor($sem);
			$mes_par_impar	= semana_par_impar($revision_mes);
			//echo $revision_mes;
			//echo "<br>";
			//echo $sem;
			//echo "<br>";
			if($mes_par_impar == 1){ //Mes par
				// Se imprime la ultima semana par del mes
				$residuo	=  $sem-$revision_mes;
				if($residuo == .75)
				{ // Se imprime esta semana
					$dias_antes_viernes = 5- $dia_semana;
					$fecha_viernes		= suma_dias($FECHA_ACTUAL,$dias_antes_viernes);
				}
				else 
				{
					//echo $residuo;
						$temp3		=0;
				 	if($residuo==0){
						$temp3		= 3;
					}else if($residuo==.25){
						$temp3		= 2;
					}else if($residuo==.50){
						$temp3		= 1;
					}
				
					$dias_antes_viernes = 5- $dia_semana;
					$tem_dias			= ($temp3*7) +  $dias_antes_viernes;
					$fecha_viernes		= suma_dias($FECHA_ACTUAL,$tem_dias);
				}
			}
			else   //Mes  es impar
			{
						$residuo	= $sem -$revision_mes;
						$temp3		=0;
						//echo $residuo;
					if($residuo==0){
						$temp3		=4;
					}else if($residuo==.25){
						$temp3		=3;
					}else if($residuo==.50){
						$temp3		=2;
					}else if($residuo==.75){
						$temp3		=1;
					}
			
					$dias_antes_viernes = 5- $dia_semana;
					$tem_dias			= ($temp3*7) + (3 * 7)  +  $dias_antes_viernes;
					$fecha_viernes		= suma_dias($FECHA_ACTUAL,$tem_dias);
			}
		}
	}
	else if($row_periodo['id']==11)  //
	{  // Trimestral
		$fecha_inicio	= $row_reporte['fecha_mantto'];
	   	$date_diff 		= ceil(abs(strtotime($fecha_inicio)-strtotime($FECHA_ACTUAL)) / 86400);
		$dia_semana		= date("w",strtotime ("now"));
		if($date_diff <0)
		{ // Si es menor que 0 entonces no ha iniciado
			$fecha_viernes	= $row_reporte['fecha_mantto'];
		}
		else
		{ 
	   		$semanas		= ceil($date_diff/7);
			$temp_residuo	= $semanas % 12;
			//echo $semanas;
			//echo "<br>";
			//echo $temp_residuo;
			if($temp_residuo == 0)
			{ // imprime esta semana
				$dias_antes_viernes = 5- $dia_semana;
				$fecha_viernes		= suma_dias($FECHA_ACTUAL,$dias_antes_viernes);
			}		 
		 	else
			{
				$temp_primera_impresion	= $semanas / 12;
				
				if($temp_primera_impresion < 1){
					$dias_antes_viernes = 5- $dia_semana;
					$fecha_viernes		= suma_dias($FECHA_ACTUAL,$dias_antes_viernes);
				}else{
					$temp_semanas_faltantes	= (12 - $temp_residuo);
					$temp_semanas_dias		= $temp_semanas_faltantes * 7;
					$dias_antes_viernes 	= 5- $dia_semana;
					$total					= $temp_semanas_dias + $dias_antes_viernes;
					$fecha_viernes			= suma_dias($FECHA_ACTUAL,$total);
				}
			}
		}			
	}
	else if($row_periodo['id']==4 )  //Semestral
	{  // Semestral
		$fecha_inicio	= $row_reporte['fecha_mantto'];
	   	$date_diff 		= ceil(abs(strtotime($fecha_inicio)-strtotime($FECHA_ACTUAL)) / 86400);
		$dia_semana		= date("w",strtotime ("now"));
		echo "daniel";
		if($date_diff <0)
		{ // Si es menor que 0 entonces no ha iniciado
		
			$fecha_viernes	= $row_reporte['fecha_mantto'];
		}
		else
		{ 
	   		$semanas		= ceil($date_diff/7);
			$temp_residuo	= $semanas % 24;
			echo $semanas;
			//echo "<br>";
			//echo $temp_residuo;
			if($temp_residuo == 0)
			{ // imprime esta semana
				$dias_antes_viernes = 5- $dia_semana;
				$fecha_viernes		= suma_dias($FECHA_ACTUAL,$dias_antes_viernes);
			}		 
		 	else
			{
				$temp_primera_impresion	= $semanas / 24;
				
				if($temp_primera_impresion < 1){
					$dias_antes_viernes = 5- $dia_semana;
					$fecha_viernes		= suma_dias($FECHA_ACTUAL,$dias_antes_viernes);
				}else{
					$temp_semanas_faltantes	= (24 - $temp_residuo);
					$temp_semanas_dias		= $temp_semanas_faltantes * 7;
					$dias_antes_viernes 	= 5- $dia_semana;
					$total					= $temp_semanas_dias + $dias_antes_viernes;
					$fecha_viernes			= suma_dias($FECHA_ACTUAL,$total);
				}
			}
		}		
	}
	else if($row_periodo['id']==5 )  //Anual
	{  // Semestral
		$fecha_inicio	= $row_reporte['fecha_mantto'];
	   	$date_diff 		= ceil(abs(strtotime($fecha_inicio)-strtotime($FECHA_ACTUAL)) / 86400);
		$dia_semana		= date("w",strtotime ("now"));
		//echo "anual<br>";
		if($date_diff <0)
		{ // Si es menor que 0 entonces no ha iniciado
		
			$fecha_viernes	= $row_reporte['fecha_mantto'];
		}
		else
		{ 
	   		$semanas		= floor($date_diff/7);
			$temp_residuo	= $semanas % 52;
			//echo $semanas;
			//echo "<br>";
			//echo $temp_residuo;
			if($temp_residuo == 0)
			{ // imprime esta semana
				$dias_antes_viernes = 5- $dia_semana;
				$fecha_viernes		= suma_dias($FECHA_ACTUAL,$dias_antes_viernes);
			}		 
		 	else
			{
				$temp_semanas_faltantes	= (52 - $temp_residuo);
				$temp_semanas_dias		= $temp_semanas_faltantes * 7;
				$dias_antes_viernes 	= 5- $dia_semana;
				$total					= $temp_semanas_dias + $dias_antes_viernes;
				$fecha_viernes			= suma_dias($FECHA_ACTUAL,$total);
			}
		}		
	}
  return($fecha_viernes);
}
//////////////////////////////////////////////////////////////////////////////////////////

/*─────────────────────────  helper  ─────────────────────────*/
function formatoFecha(string $iso) : string
{
    $dt = DateTime::createFromFormat('Y-m-d', substr($iso,0,10));
    if (!$dt) return $iso;                 // fallback si viene mal

    $meses = [
        'Enero','Febrero','Marzo','Abril','Mayo','Junio',
        'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'
    ];

    $dia   = $dt->format('d');             // 01-31
    $mes   = $meses[$dt->format('n')-1];   // nombre en ES
    $anio  = $dt->format('y');             // 24 → “24”

    return "$dia/$mes/$anio";              // 11/Junio/25
}

?>