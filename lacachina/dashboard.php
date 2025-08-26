<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="dashboard">
  <h1>Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?> 👋</h1>
  <p>Has iniciado sesión correctamente.</p>
  <?php if ($_SESSION['rol'] === 'admin'): ?>
      <p><a href="admin.php">Ir al panel de administración</a></p>
  <?php endif; ?>
  <p><a href="logout.php">Cerrar Sesión</a></p>
</div>
</body>
</html>
