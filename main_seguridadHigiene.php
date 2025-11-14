<?php
/*─── sesión obligatoria ───*/
session_start();

/* si llegan sin iniciar sesión los mandamos al login */
if (!isset($_SESSION['uid'])) {
    header('Location: login.php');
    exit;
}

/* Solo usuarios con el rol 'seguridad_higiene' pueden estar aquí 
if (!in_array('seguridad_higiene', $_SESSION['roles'])) {
    header('Location: login.php'); // O a una página de "acceso denegado"
    exit;
}
*/
/* Nombre que pintaremos en el header */
$NOMBRE = $_SESSION['nombre'] ?? $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inspección de montacargas - S&H</title>
    <link rel="icon" type="image/png" href="CSS/img/favicon.ico">
    <link rel="stylesheet" href="CSS/styleIndex.css">
    <style>
        .user-box { display: flex; align-items: center; gap: 12px; margin-left: auto; color: #fff; }
        .user-name { font-weight: 600; }
        .logout { color: #fff; font-size: .9rem; text-decoration: underline; cursor: pointer; }
        .logout:hover { text-decoration: none; }
        .pagination { display: flex; justify-content: center; list-style: none; padding: 0; margin-top: 20px; }
        .pagination li { margin: 0 5px; }
        .pagination a { display: block; padding: 8px 16px; text-decoration: none; color: #09518b; border: 1px solid #ddd; }
        .pagination a.active { background-color: #09518b; color: white; border: 1px solid #09518b; }
        .pagination a:hover:not(.active) { background-color: #ddd; }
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
                <a class="nav-item" href="main_seguridadHigiene.php?selector=todos_registros">
                    <img src="CSS/img/revision.png" class="nav-ico" alt="">
                    <span class="nav-label">Todos los Registros</span>
                </a>
                <hr>
                <div class="user-block">
                    <div class="letter"><?= strtoupper($NOMBRE[0]) ?></div>
                    <strong class="user-name">
                        Seguridad e Higiene:<br><?= htmlspecialchars($NOMBRE) ?>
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
            /* ——— router muy simple ——— */
            $selector = $_GET['selector'] ?? '';
            switch ($selector) {
                case 'todos_registros':
                    require 'modulosRegistros/allRegistros.php';
                    break;
                case 'registro_inspeccion':
                    require 'modulosRevisionRegistro/registro.php';
                    break;
                default:
                    echo '<h3>Bienvenido, selecciona una opción del menú para ver los registros.</h3>';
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