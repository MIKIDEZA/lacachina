<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/includes/db.php";

function getSessionUserId() {
    if (isset($_SESSION['usuario_id'])) return (int)$_SESSION['usuario_id'];
    if (isset($_SESSION['usuario']['id'])) return (int)$_SESSION['usuario']['id'];
    return null;
}

$myId = getSessionUserId();
if (!$myId) {
    header("Location: login.php");
    exit();
}

// revisar si el actual es admin (id==1 o nivel 'Oro')
$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$myId]);
$me = $stmt->fetch(PDO::FETCH_ASSOC);
$isAdmin = ($me && ($me['id'] == 1 || ($me['nivel'] ?? '') === 'Oro'));
if (!$isAdmin) {
    echo "Acceso denegado. No eres administrador.";
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: admin.php");
    exit();
}

$idUsuario = intval($_GET['id']);

// obtener usuario a editar
$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$idUsuario]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$usuario) {
    echo "Usuario no encontrado.";
    exit();
}

// procesar POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $monedas = intval($_POST['monedas']);
    $nivel = $_POST['nivel'];
    $reputacion = floatval($_POST['reputacion']);
    $ubicacion = trim($_POST['ubicacion']);

    // seguridad: validar nivel (solo valores permitidos)
    $niveles_validos = ['Bronce','Plata','Oro'];
    if (!in_array($nivel, $niveles_validos)) $nivel = 'Bronce';

    $stmt = $conn->prepare("UPDATE usuarios SET monedas = ?, nivel = ?, reputacion = ?, ubicacion = ? WHERE id = ?");
    $stmt->execute([$monedas, $nivel, $reputacion, $ubicacion, $idUsuario]);

    header("Location: admin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Editar Usuario</title>
<style>
body{font-family:Arial;margin:0;background:#f4f7fa;padding:20px;}
.container{max-width:600px;margin:auto;background:#fff;padding:18px;border-radius:10px;box-shadow:0 8px 24px rgba(0,0,0,0.06);}
label{display:block;margin-top:10px;font-weight:bold;}
input,select{width:100%;padding:8px;margin-top:6px;border-radius:6px;border:1px solid #ccc;}
.btns{margin-top:14px;}
button{padding:10px 14px;border-radius:8px;border:none;background:#2a9d8f;color:#fff;font-weight:bold;}
a.cancel{margin-left:10px;padding:10px 14px;border-radius:8px;background:#e63946;color:#fff;text-decoration:none;}
</style>
</head>
<body>
<div class="container">
  <h2>Editar usuario #<?= $usuario['id'] ?> — <?= htmlspecialchars($usuario['nombre']) ?></h2>
  <form method="post">
    <label>Monedas</label>
    <input type="number" name="monedas" value="<?= (int)$usuario['monedas'] ?>" required>

    <label>Nivel</label>
    <select name="nivel" required>
      <option value="Bronce" <?= $usuario['nivel']=='Bronce' ? 'selected' : '' ?>>Bronce</option>
      <option value="Plata" <?= $usuario['nivel']=='Plata' ? 'selected' : '' ?>>Plata</option>
      <option value="Oro" <?= $usuario['nivel']=='Oro' ? 'selected' : '' ?>>Oro</option>
    </select>

    <label>Reputación</label>
    <input type="number" step="0.1" name="reputacion" value="<?= htmlspecialchars($usuario['reputacion']) ?>" required>

    <label>Ubicación</label>
    <input type="text" name="ubicacion" value="<?= htmlspecialchars($usuario['ubicacion']) ?>" required>

    <div class="btns">
      <button type="submit">Guardar</button>
      <a class="cancel" href="admin.php">Cancelar</a>
    </div>
  </form>
</div>
</body>
</html>
