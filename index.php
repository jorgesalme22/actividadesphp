<!DOCTYPE html>
<html>
<head>
    <title>SportZone</title>
</head>
<body>

<?php include "navbar.php"; ?>

<h1>Bienvenido a SportZone</h1>
<p>Tienda de artículos deportivos que no se especializa en ningún deporte, 
    tiene varias cosas de diferentes deportes.</p>

<?php
if (isset($_SESSION['usuario'])) {
    echo "<p>Hola, ".$_SESSION['usuario']."</p>";
}
?>

<?php include "footer.php"; ?>
</body>
</html>

