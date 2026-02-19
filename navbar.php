<?php session_start(); ?>
<nav style="background-color: #333; padding: 10px;">
    <a href="index.php" style="color:white; margin-right:15px;">Home</a>
    <?php if (!isset($_SESSION['usuario'])): ?>
        <a href="registro.php" style="color:white; margin-right:15px;">Registro</a>
        <a href="login.php" style="color:white;">Login</a>
    <?php else: ?>
        <a href="producto.php" style="color:white; margin-right:15px;">Productos</a>
        <a href="logout.php" style="color:white;">Logout</a>
    <?php endif; ?>
</nav>