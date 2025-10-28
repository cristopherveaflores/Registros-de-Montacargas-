<?php
session_start();

/* si llegan sin iniciar sesión los mandamos al login */
if (!isset($_SESSION['uid'])) {
    header('Location: login.php');
    exit;
}

/* Nombre que pintaremos en el header */
$NOMBRE = $_SESSION['nombre'] ?? $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inspección de montacargas</title>
    <link rel="icon" type="image/png" href="CSS/img/favicon.ico">
    <link rel="stylesheet" href="CSS/styleIndex.css">
    <style>
        /* ——— caja usuario ——— */
        .user-box {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-left: auto;
            color: #fff
        }

        .user-name {
            font-weight: 600
        }

        .logout {
            color: #fff;
            font-size: .9rem;
            text-decoration: underline;
            cursor: pointer
        }

        .logout:hover {
            text-decoration: none
        }
    </style>
</head>

<body>
    <header class="jider">
        <button id="navToggle" class="nav-toggle" aria-label="Menú">&#9776;</button>
        
        <img src="CSS/img/hirsh_ICON.jpg" class="logo">
        <h2 class="titulo">INSPECCIÓN DE MONTACARGAS</h2>

    </header>

    <div id="wrapper" class="with‑overlay">
        <div id="pageNav">
            <div class="relatedLinks">
                <a class="nav-item"
                    href="main_coordinador.php?selector=todos_registros">
                    <img src="CSS/img/revision.png" class="nav-ico" alt="">
                    <span class="nav-label">Revisión diaria montacargas</span>
                </a>
                <a class="nav-item"
                    href="main_coordinador.php?selector=mantenimiento">
                    <img src="CSS/img/mantenimiento.png" class="nav-ico" alt="">
                    <span class="nav-label">Entrega mantenimiento</span>
                </a>
                <a class="nav-item"
                    href="main_coordinador.php?selector=prestamos">
                    <img src="CSS/img/prestamo.png" class="nav-ico" alt="">
                    <span class="nav-label">Control de préstamos</span>
                </a>
                <hr>
                <div class="user-block">
                    <div class="letter"><?= strtoupper($NOMBRE[0]) ?></div>
                    <strong class="user-name">
                        Coordinador:<br><?= htmlspecialchars($NOMBRE) ?>
                    </strong>
                </div><br>

                <a class="nav-item-logout-link" href="login.php?sent=2">
                    <img src="CSS/img/logOut.png" class="nav-ico" alt="">
                    <span class="nav-label">Cerrar&nbsp;sesión</span>
                </a>
            </div>
        </div>

        <div id="content">
            <?php
          
$allowed = [
  'todos_registros'=>'modulosRegistros/allRegistros.php',
  'mantenimiento'=>'modulosRegistros/mantenimiento.php',
  'prestamos'=>'modulosRegistros/prestamos.php',
  'registrar_inspeccion'=>'inspeccion.php',
  'registro_inspeccion'=>'modulosRevisionRegistro/registro.php',
  'registrar_mantenimiento'=>'registrar_mantenimiento.php',
  'registro_mantenimiento'=>'modulosRevisionRegistro/registroMantenimiento.php',
  'registrar_prestamo'=>'registrar_prestamo.php',
  'registro_prestamo'=>'modulosRevisionRegistro/registroPrestamo.php'
];

$selector = $_GET['selector'] ?? '';

if ($selector && isset($allowed[$selector])) {
    require $allowed[$selector];
} else {
    echo '<h3>Bienvenido, selecciona una opción del menú.</h3>';
}
?>
        </div>
    </div>

    <script>
        /* ==========  menú plegable  ========== */
        document.addEventListener('DOMContentLoaded', () => {
            const wrapper = document.getElementById('wrapper');
            const btn = document.getElementById('navToggle');

            if (!wrapper || !btn) return;

            /* restaurar última elección */
            if (localStorage.getItem('navClosed') === '1')
                wrapper.classList.add('nav-collapsed');

            btn.addEventListener('click', () => {
                wrapper.classList.toggle('nav-collapsed');
                localStorage.setItem('navClosed',
                    wrapper.classList.contains('nav-collapsed') ? '1' : '0');
            });
        });
    </script>
</body>

</html>