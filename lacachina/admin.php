<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    echo "❌ Acceso denegado. No eres administrador.<br>";
    echo "<a href='dashboard.php'>Volver al dashboard</a>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel de Administración</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="dashboard">
  <h1>Panel de Administración</h1>
  <p>Aquí podrás gestionar usuarios, reportes, etc.</p>
  <p><a href="dashboard.php">Volver al Dashboard</a></p>
</div>
</body>
</html>
