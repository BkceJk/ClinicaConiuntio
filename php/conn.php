<?php
// php/conn.php
$host = "localhost"; 
$user = "ivancand_usuariocentro"; 
$pass = "lb5B(^D)j@1c8x-N"; 
$db   = "ivancand_centro terapeutico";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    // Si falla la conexión, devolvemos un JSON de error para que el frontend lo detecte
    die(json_encode(["success" => false, "message" => "Error de conexión a Clever Cloud: " . mysqli_connect_error()]));
}

// Configuración de caracteres para que se vean bien los acentos
mysqli_set_charset($conn, "utf8");