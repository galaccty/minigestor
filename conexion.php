<?php
// Configuración de la base de datos
$host     = "localhost";
$usuario  = "root";     // Usuario por defecto en XAMPP/WAMP
$password = "";         // Por defecto es vacío en XAMPP
$base_datos = "minigestor";

// Crear la conexión
$conn = mysqli_connect($host, $usuario, $password, $base_datos);

// Verificar si la conexión tuvo éxito
if (!$conn) {
    die("❌ Error de conexión: " . mysqli_connect_error());
}

// Configurar el conjunto de caracteres a UTF-8 para que acepten tildes y eñes
mysqli_set_charset($conn, "utf8");

// Si llegas aquí, la conexión es exitosa
?>  