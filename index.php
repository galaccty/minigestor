<?php 
include 'conexion.php'; 

$cat_id = isset($_GET['cat']) ? $_GET['cat'] : 1; 

$res_nombre = mysqli_query($conn, "SELECT nombre FROM categoria WHERE id_categoria = $cat_id");
$nombre_cat_actual = ($res_nombre && mysqli_num_rows($res_nombre) > 0) ? mysqli_fetch_assoc($res_nombre)['nombre'] : "General";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>MiniGestor - <?php echo $nombre_cat_actual; ?></title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .task-item { transition: all 0.3s ease; }
        
        /* Estilo de tarea completada */
        .task-item.completed {
            background-color: #d4edda !important;
            border-left-color: #28a745 !important;
        }
        .task-item.completed p { text-decoration: line-through; color: #6c757d; }

        /* El botón de eliminar empieza oculto */
        .btn-eliminar {
            display: none;
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.8rem;
        }

        /* Solo se muestra cuando la tarea tiene la clase 'completed' */
        .task-item.completed .btn-eliminar {
            display: inline-block;
        }
        
        .btn-eliminar:hover { background-color: #c0392b; }

        /* Fondo oscuro translúcido */
.modal-overlay {
    display: none; /* Oculto por defecto */
    position: fixed;
    top: 0; left: 0; width: 100%; height: 100%;
    background: rgba(0, 0, 0, 0.6);
    z-index: 1000;
    justify-content: center;
    align-items: center;
    backdrop-filter: blur(3px);
}

/* Caja blanca del mensaje */
.modal-content {
    background: white;
    padding: 30px;
    border-radius: 15px;
    text-align: center;
    max-width: 400px;
    width: 90%;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    animation: aparecer 0.3s ease;
}

@keyframes aparecer {
    from { transform: translateY(-20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

.modal-icon { font-size: 50px; margin-bottom: 10px; }

.modal-buttons { display: flex; gap: 10px; margin-top: 25px; justify-content: center; }

.btn-cancelar { background: #eee; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: bold; }
.btn-confirmar { background: #e74c3c; color: white; text-decoration: none; padding: 10px 20px; border-radius: 8px; font-weight: bold; }

.btn-confirmar:hover { background: #c0392b; }

    </style>
</head>
<body>

<header>
    <h1>MINIGESTOR v1.0</h1>
</header>

<div id="modalConfirmar" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-icon">⚠️</div>
        <h3>¿Estás seguro?</h3>
        <p>Esta tarea se eliminará permanentemente de tu lista.</p>
        <div class="modal-buttons">
            <button onclick="cerrarModal()" class="btn-cancelar">No, mantener</button>
            <a id="enlaceEliminar" href="#" class="btn-confirmar">Sí, eliminar</a>
        </div>
    </div>
</div>


<div class="main-container">
    <nav>
        <h3>Categorías</h3>
        <ul>
            <?php
            $res_menu = mysqli_query($conn, "SELECT * FROM categoria");
            while($c = mysqli_fetch_assoc($res_menu)) {
                $clase_activa = ($c['id_categoria'] == $cat_id) ? 'class="active"' : '';
                echo "<li><a href='index.php?cat={$c['id_categoria']}' $clase_activa>● {$c['nombre']}</a></li>";
            }
            ?>
        </ul>
    </nav>

    <main>
        <div class="card">
            <h2>Tareas de: <?php echo $nombre_cat_actual; ?></h2>
            <br>
            
            <form action="guardar.php" method="POST" style="display: flex; gap: 10px; flex-wrap: wrap;">
                <input type="hidden" name="id_categoria" value="<?php echo $cat_id; ?>">
                <input type="text" name="titulo" placeholder="¿Qué hay que hacer?" style="flex: 2;" required>
                <input type="date" name="fecha_limite" style="flex: 1;" required>
                <button type="submit">Añadir</button>
            </form>

            <hr><br>

            <div class="task-list">
                <?php
                $sql_tareas = "SELECT * FROM tarea WHERE id_categoria = '$cat_id' ORDER BY id_tarea DESC";
                $res_tareas = mysqli_query($conn, $sql_tareas);

                if($res_tareas && mysqli_num_rows($res_tareas) > 0) {
                    while($t = mysqli_fetch_assoc($res_tareas)) {
                        echo "<div class='task-item' id='tarea-{$t['id_tarea']}' style='background: #fdfdfd; padding: 15px; margin-bottom: 10px; border-left: 4px solid #1abc9c; border-radius: 4px; display: flex; justify-content: space-between; align-items: center;'>
                                <div style='display: flex; align-items: center; gap: 15px;'>
                                    <input type='checkbox' onchange='marcarCompletada(this, \"tarea-{$t['id_tarea']}\")' style='transform: scale(1.5); cursor: pointer;'>
                                    <div>
                                        <p style='margin:0; font-weight:bold;'>" . $t['nombre'] . "</p>
                                        <small style='color: #e67e22;'>📅 Límite: " . $t['fecha_limite'] . "</small>
                                    </div>
                                </div>
                                <a href='eliminar.php?id={$t['id_tarea']}&cat=$cat_id' class='btn-eliminar' onclick='return confirm(\"¿Seguro que quieres borrar esta tarea?\")'>Eliminar</a>
                              </div>";
                    }
                } else {
                    echo "<p style='text-align: center; color: gray;'>No hay tareas pendientes.</p>";
                }
                ?>
            </div>
        </div>
    </main>
</div>

<script>
function confirmarBorrado(url) {
    // Mostramos el modal
    document.getElementById('modalConfirmar').style.display = 'flex';
    // Ponemos la URL de eliminación en el botón "Sí, eliminar"
    document.getElementById('enlaceEliminar').href = url;
}

function cerrarModal() {
    // Escondemos el modal
    document.getElementById('modalConfirmar').style.display = 'none';
}

// Cerrar si el usuario hace clic fuera de la caja blanca
window.onclick = function(event) {
    let modal = document.getElementById('modalConfirmar');
    if (event.target == modal) {
        cerrarModal();
    }
}

    function marcarCompletada(checkbox, idTarea) {
        const elementoTarea = document.getElementById(idTarea);
        if (checkbox.checked) {
            elementoTarea.classList.add('completed');
        } else {
            elementoTarea.classList.remove('completed');
        }
    }
</script>

</body>
</html>