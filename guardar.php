<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = mysqli_real_escape_string($conn, $_POST['titulo']);
    $id_cat = $_POST['id_categoria'];
    
    // Capturamos la fecha del formulario
    $fecha = $_POST['fecha_limite']; 

    // Si la fecha llega vacía, le ponemos la de hoy por defecto para que no salga 0000
    if(empty($fecha)) { $fecha = date("Y-m-d"); }

    $sql = "INSERT INTO tarea (nombre, fecha_limite, id_categoria, id_usuario) 
            VALUES ('$titulo', '$fecha', '$id_cat', 1)";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php?cat=" . $id_cat);
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>