<?php

//define('DB_PASS',     'hirsh');    // ← tu contraseña
define('DB_PASS',     'hirsh');    // ← tu contraseña
define('DB_HOST',     'localhost');
define('DB_USER',     'root');        // ← tu usuario
define('DB_NAME',     'prestamontacargas_db');


function connectToDatabase(
    string $host = DB_HOST,
    string $user = DB_USER,
    string $pass = DB_PASS,
    string $db   = DB_NAME
): mysqli
{
    $mysqli = new mysqli($host, $user, $pass, $db);

    if ($mysqli->connect_error) {
        throw new RuntimeException(
            "Error de conexión ({$mysqli->connect_errno}): {$mysqli->connect_error}"
        );
    }
    $mysqli->set_charset('utf8mb4');

    return $mysqli;
}
?>
