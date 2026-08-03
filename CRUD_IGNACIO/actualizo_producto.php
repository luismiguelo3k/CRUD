<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_producto = $_POST['id'];
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $descripcion = $_POST['descripcion'];

    $sql = "UPDATE productos SET nombre='$nombre', precio='$precio',
     descripcion='$descripcion' WHERE id='$id_producto'";

    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
        $imagen = file_get_contents($_FILES['imagen']['tmp_name']);
        $imagen = mysqli_real_escape_string($conectar, $imagen);
        $sql = "UPDATE productos SET nombre='$nombre', precio='$precio', 
        descripcion='$descripcion', imagen='$imagen' WHERE id='$id_producto'";
    }

    $resultado = mysqli_query($conectar, $sql);

    if ($resultado) {
        header('Location: tabla_datos.php');
        exit;
    } else {
        echo "Error al actualizar los datos: " . mysqli_error($conectar);
    }
} else {
    echo "Método de solicitud no válido.";
}
?>