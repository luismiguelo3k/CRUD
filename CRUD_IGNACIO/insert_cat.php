<?php

include "conexion.php";

$nombre=$_POST['nombre'];
$descripcion=$_POST['descripcion'];
$precio=$_POST['precio'];
$imagen= addslashes(file_get_contents($_FILES['imagen']['tmp_name']));


$insertar = "INSERT INTO productos(nombre, descripcion, precio, imagen)
values ('$nombre', '$descripcion', '$precio', '$imagen')";

$query = mysqli_query($conectar, $insertar);   

?>