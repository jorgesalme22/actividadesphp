<?php
session_start();
if (isset($_SESSION['usuario'])) header("Location: index.php");

include "db.php";
$error = "";

if ($_POST) {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $sql = "SELECT * FROM usuarios WHERE email='$email'";
    $resultado = $conexion->query($sql);

    if ($resultado->num_rows == 1) {
        $user = $resultado->fetch_assoc();
        if (password_verify($pass, $user['password'])) {
            $_SESSION['usuario'] = $user['email'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Contraseña incorrecta";
        }
    } else {
        $error = "Usuario no encontrado";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include "navbar.php"; ?>

<div class="container mt-4" style="max-width:400px;">
  <h2>Login</h2>
  <form method="post">
    <div class="mb-3">
      <input class="form-control" type="email" name="email" placeholder="Email" required>
    </div>
    <div class="mb-3">
      <input class="form-control" type="password" name="password" placeholder="Contraseña" required>
    </div>
    <button class="btn btn-success w-100">Entrar</button>
  </form>
  <?php if($error): ?>
    <div class="alert alert-danger mt-3"><?= $error ?></div>
  <?php endif; ?>
</div>

<?php include "footer.php"; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>