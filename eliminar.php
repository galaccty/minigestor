<?php
include 'conexion.php';

// Verificamos que lleguen los datos por la URL
if (isset($_GET['id']) && isset($_GET['cat'])) {
    
    $id_tarea = $_GET['id'];
    $cat_id   = $_GET['cat'];

    // Consulta para borrar. 
    // Usamos id_tarea porque así se llama en tu tabla
    $sql = "DELETE FROM tarea WHERE id_tarea = $id_tarea";

    if (mysqli_query($conn, $sql)) {
        // Si sale bien, regresamos a la categoría donde estábamos
        header("Location: index.php?cat=" . $cat_id);
        exit(); // Es importante poner exit después de un header
    } else {
        echo "Error al eliminar: " . mysqli_error($conn);
    }

} else {
    echo "Faltan parámetros para eliminar.";
}
?>