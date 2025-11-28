<?php
/*─── sesión obligatoria ───*/
session_start();

/* si llegan sin iniciar sesión los mandamos al login */
if (!isset($_SESSION['uid'])) {
    header('Location: login.php');
    exit;
}

// integrar codigo para que ningun usuario que no sea operador regrese a login
if (strcasecmp($_SESSION['usr_permisos'][3] ?? '', 'operador') !== 0 && strcasecmp($_SESSION['usr_permisos'][3] ?? '', 'coordinador') !== 0) {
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
<!-- Barra de navegación principal, donde se puede ingresar a los apartados de revision diaria 
 control de prestamos, -->
    <div id="wrapper" class="with‑overlay">
        <div id="pageNav">
            <div class="relatedLinks">
                <a class="nav-item"
                    href="main_operador.php?selector=todos_registros">
                    <img src="CSS/img/revision.png" class="nav-ico" alt="">
                    <span class="nav-label">Revisión diaria montacargas</span>
                </a>
                <a class="nav-item"
                    href="main_operador.php?selector=prestamos">
                    <img src="CSS/img/prestamo.png" class="nav-ico" alt="">
                    <span class="nav-label">Control de préstamos</span>
                </a>
                <hr>
                <div class="user-block">
                    <div class="letter"><?= strtoupper($NOMBRE[0]) ?></div>
                    <strong class="user-name">
                        Operador:<br><?= htmlspecialchars($NOMBRE) ?>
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
            /* ——— router muy simple ——— */
            $selector = $_GET['selector'] ?? '';
            switch ($selector) {
                case 'todos_registros':
                    require 'modulosRegistros/allRegistros.php';
                    break;
                case 'mantenimiento':
                    require 'modulosRegistros/mantenimiento.php';
                    break;
                case 'prestamos':
                    require 'modulosRegistros/prestamos.php';
                    break;
                case 'registrar_inspeccion':
                    require 'inspeccion.php';
                    break;
                case 'registro_inspeccion':
                    require 'modulosRevisionRegistro/registro.php';
                    break;
                case 'registrar_mantenimiento':
                    require 'registrar_mantenimiento.php';
                    break;
                case 'registro_mantenimiento':
                    require 'modulosRevisionRegistro/registroMantenimiento.php';
                    break;
                case 'registrar_prestamo':
                    require 'registrar_prestamo.php';
                    break;
                case 'registro_prestamo':
                    require 'modulosRevisionRegistro/registroPrestamo.php';
                    break;
                default:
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