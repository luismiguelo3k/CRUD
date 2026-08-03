<?php

include "conexion.php";

$id=$_REQUEST['id'];
$sql="DELETE FROM productos WHERE id=$id";
$resultdo = $conectar ->query($sql);

if($resultdo){
    header("location: tabla_datos.php");

}else{
    echo"no se elimino el dato";
}


?>