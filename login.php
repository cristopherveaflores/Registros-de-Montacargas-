<?php
/*────────────────────  DATA & SESSION  ────────────────────*/
date_default_timezone_set('America/Tijuana');
session_start();
require 'conexion.php';
$link = connectToDatabase();
$link->set_charset('utf8mb4');

/*───── post / logout ─────*/
$sent     = (int)($_POST['sent'] ?? 0);
$sent     = (int)($_REQUEST['sent'] ?? 0);
$usuario  = trim($_POST['usuario'] ?? '');
$password = $_POST['password'] ?? '';

$error_msg = ''; // Variable para almacenar el mensaje de error

if ($sent === 2) {                 // logout
    session_destroy();
    header('Location: login.php');
    exit;
}

if ($sent === 1) {                 // intento de login // INSERT INTO `usuarios` (`noemp`, `nombre`, `apellidos`, `evaluaciontecnica`, `lider`, 'rol' ,'usuario', 'password', `status`, `creado_en`) VALUES
    $sql = "SELECT u.*
              FROM usuarios u
              WHERE u.usuario = ?";
    $st  = $link->prepare($sql);
    $st->bind_param('s', $usuario);
    $st->execute();
    $rows = $st->get_result()->fetch_all(MYSQLI_ASSOC);
    $st->close();
    
    if (!$rows || !($password === ($rows[0]['password'] ?? null))) {
        $error_msg = 'Usuario o contraseña incorrectos';
    } else {
        $u = $rows[0]; // Ahora es seguro acceder a $rows[0]
        if ($u['status'] !== 'ACTIVO')  $error_msg = 'Usuario inactivo';
    }
    
       //  se agregan todos los nombres de las columnas de la tabla usuarios
    if (!$error_msg) {
        $_SESSION['uid']               = $u['noemp'];
        $_SESSION['usuario']           = $u['usuario'];
        $_SESSION['nombre'] = explode(" ", trim($u['nombre']))[0] . " " . explode(" ", trim($u['apellidos']))[0]; // con esta funcion se obtiene nombre y apellido
        $_SESSION['evaluaciontecnica'] = $u['evaluaciontecnica'];
        $_SESSION['lider']             = $u['lider'];
        $_SESSION['roles']             = [$u['rol']]; // El rol es un string, lo guardamos en un array para mantener compatibilidad
        $_SESSION['status']            = $u['status'];
        $_SESSION['creado_en']         = $u['creado_en'];
        $_SESSION['usr_permisos'][3] = $u['rol'];
        
        
        
        //Se difinen las rutas despues de iniciar seccion apartir de su usuario  
        $dest = in_array('coordinador', $_SESSION['roles'])      ? 'main_coordinador.php'
              : (in_array('operador', $_SESSION['roles'])        ? 'main_operador.php'
              : (in_array('seguridadhigiene', $_SESSION['roles']) ? 'main_seguridadHigiene.php' 
              : 'main_mantenimiento.php'));
        header("Location: $dest");
        exit;
    }
}

// nuestra un mensaje de error cuando no se inicia seccion con las credenciales autorizadas.
function error($msg){
    echo "
        <script src='libs/sweetalert2/sweetalert2.all.min.js'></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon:'error',
                    text:'$msg',
                    customClass: { htmlContainer: 'mensaje-error-login' },
                }).then(() => history.back());
            });
        </script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Hirsh – Login</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<link rel="icon" type="image/png" href="CSS/img/favicon.ico">

<link href="CSS/styles_login.css" rel="stylesheet">
<style>
    .mensaje-error-login {
        color: black !important; /* Letras negras */
        font-size: 1.25rem !important; /* Tamaño de letra más grande */
        font-weight: 500;
    }
</style>

</head>
<body>

<form class="card" action="login.php" method="post" autocomplete="off">
  <img class="logo" src="CSS/IMG/hirshlogo.png">
   <h1><small style="font-weight:500">Sistema de Inspección de Montacargas</small></h1>

   <!-- usuario -->
   <div class="field">
     <input  type="text" name="usuario" id="usuario" required maxlength="30" placeholder=" ">
     <label  for="usuario">Usuario</label>
     <i class="fa-solid fa-user"></i>
   </div>

   <!-- password -->
   <div class="field">
     <input  type="password" name="password" id="password" required maxlength="40" placeholder=" ">
     <label  for="password">Contraseña</label>
     <i class="fa-solid fa-lock"></i>
   </div>

   <button type="submit">Ingresar</button>
<div style="text-align: center;"><br>
   <img src="CSS/IMG/icons8-forklift-48.png" >
</div>
   <input type="hidden" name="sent" value="1">
</form>

<?php if ($error_msg): ?>
<script src='libs/sweetalert2/sweetalert2.all.min.js'></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'error',
            text: '<?= $error_msg ?>',
            customClass: {
                htmlContainer: 'mensaje-error-login'
            }
        });
    });
</script>
<?php endif; ?>
</body>
</html>
