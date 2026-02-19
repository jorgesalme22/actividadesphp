<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

include "db.php";
$sql = "SELECT * FROM productos";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Productos</title>
</head>
<body>

<?php include "navbar.php"; ?>

<h2>Catálogo de Productos</h2>
<table border="1" cellpadding="5">
<tr>
    <th>Imagen</th>
    <th>Nombre</th>
    <th>Descripción</th>
    <th>Precio</th>
</tr>
<?php
if ($resultado->num_rows > 0) {
    while($p = $resultado->fetch_assoc()) {
        echo "<tr>
                <td><img src='".$p['imagen']."' width='100'></td>
                <td>".$p['nombre']."</td>
                <td>".$p['descripcion']."</td>
                <td>".$p['precio']." €</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='4'>No hay productos</td></tr>";
}
?>
</table>

<?php include "footer.php"; ?>
</body>
</html>