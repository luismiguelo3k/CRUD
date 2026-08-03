<?php
include 'conexion.php';

if (isset($_GET['id'])) {
    $id_producto = $_GET['id'];

    $sql = "SELECT * FROM productos WHERE id = '$id_producto'";
    $resultado = mysqli_query($conectar, $sql);

    if ($resultado) {
        $producto = mysqli_fetch_assoc($resultado);
    } else {
        echo "Error al obtener los datos del producto.";
        exit;
    }
} else {
    echo "ID de producto no especificado.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Editar Producto</h2>
        <form action="actualizo_producto.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">

            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" name="nombre" value="<?php echo $producto['nombre']; ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="precio" class="form-label">Precio</label>
                <input type="text" class="form-control" name="precio" value="<?php echo $producto['precio']; ?>" required>
            </div>

            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <input type="text" class="form-control" name="descripcion" value="<?php echo $producto['descripcion']; ?>" required>
            </div>

            <div class="mb-3">
                <label for="imagen" class="form-label">Subir Nueva Imagen (Opcional)</label>
                <input type="file" class="form-control" name="imagen">
            </div>

            <button type="submit" class="btn btn-primary">Actualizar</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>