<?php
session_start();
if (isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}

include "db.php";
$msg = "";

if ($_POST) {
    $nombre = $_POST['nombre'];
    $apellidos = $_POST['apellidos'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (email,nombre,apellidos,password) VALUES ('$email','$nombre','$apellidos','$password')";
    if ($conexion->query($sql) === TRUE) {
        $msg = "Usuario registrado correctamente";
    } else {
        $msg = "Error: el email ya existe o hay un problema";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registro</title>
</head>
<body>

<?php include "navbar.php"; ?>

<h2>Registro</h2>
<form method="post">
    <input name="nombre" placeholder="Nombre" required><br><br>
    <input name="apellidos" placeholder="Apellidos" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Contraseña" required><br><br>
    <button>Registrar</button>
</form>
<p><?= $msg ?></p>

<?php include "footer.php"; ?>
</body>
</html>
