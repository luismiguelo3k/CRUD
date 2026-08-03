<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>categorias</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body> <br><br>
    <div class="container">
        <h4 class="text-center">Nustras categorias</h4>
        <div class="row">

<?php
include "conexion.php";

$query = mysqli_query($conectar, "SELECT * FROM productos");
while ( $consulta = mysqli_fetch_array($query)) {
?>
<div class="col-md-3 g-4 p-2">
        <div class="card p-4" style="width: 16rem;">
            <?php echo'<img height="200px" width="200px"
            src="data:image/jpg;base64, '.base64_encode($consulta['imagen']).'">' ?>
            <div class="card-body">
                <h5 class="card-title"><?php echo $consulta['nombre']; ?></h5>
                <p class="card-text"><?php echo $consulta['descripcion']; ?></p>
                <h5 class="card-title"><?php echo $consulta['precio']; ?></h5>
                <a href="#" class="btn btn-primary">ver productos</a>
            </div>
        </div>
</div>
<?php
}
?>

    </div>
</body>
</html>