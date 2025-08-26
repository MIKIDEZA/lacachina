<?php
session_start();
include "includes/db.php";

// Últimas 20 publicaciones ventas/compras
$ventas = $conn->query("SELECT p.*, u.nombre, u.ubicacion AS usuario_ubicacion FROM publicaciones p JOIN usuarios u ON p.usuario_id=u.id WHERE tipo='venta' ORDER BY fecha_publicacion DESC LIMIT 20")->fetchAll(PDO::FETCH_ASSOC);
$compras = $conn->query("SELECT p.*, u.nombre, u.ubicacion AS usuario_ubicacion FROM publicaciones p JOIN usuarios u ON p.usuario_id=u.id WHERE tipo='compra' ORDER BY fecha_publicacion DESC LIMIT 20")->fetchAll(PDO::FETCH_ASSOC);

// Productos calientes iniciales
$productos_calientes = $conn->query("SELECT p.*, u.nombre, JSON_LENGTH(p.reacciones) AS total_reacciones FROM publicaciones p JOIN usuarios u ON p.usuario_id=u.id WHERE JSON_LENGTH(reacciones)>=25 ORDER BY total_reacciones DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

// Podio TOP inicial
$podio = $conn->query("SELECT p.*, u.nombre, JSON_LENGTH(p.reacciones) AS total_reacciones FROM publicaciones p JOIN usuarios u ON p.usuario_id=u.id ORDER BY total_reacciones DESC LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>La Cachina Digital</title>
<link rel="stylesheet" href="styles.css">
<style>
body { font-family: Arial, sans-serif; margin: 20px; background:#f4f7fa; }
h1,h2 { color: #2a9d8f; }
.pizarra { display:flex; gap:20px; max-height:80vh; overflow-y:auto; }
.columna { width:45%; }
.publicacion { border:1px solid #ccc; padding:8px 10px; margin-bottom:5px; border-radius:5px; background:#fff; font-size:0.95rem; min-height:80px; max-height:100px; overflow:hidden; }
.publicacion strong { display:block; margin-bottom:3px; font-size:1rem; }
.podio { margin-bottom:20px; background:#fdfdfd; padding:10px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1);}
.producto-caliente { border:2px solid #ff5722; padding:8px 10px; margin-bottom:5px; border-radius:5px; background:#fff3e0; font-size:0.95rem; max-height:90px; overflow:hidden; }
button.reaccionar { cursor:pointer; background:#ff5722; color:#fff; border:none; border-radius:4px; padding:4px 8px; font-size:0.85rem; margin-top:5px; transition: transform 0.2s; }
button.reaccionar:hover { transform: scale(1.1); }
a.whatsapp { text-decoration:none; color:#2a9d8f; font-weight:bold; margin-left:10px;}
</style>
</head>
<body>
<h1>Pizarra Viva</h1>

<!-- Podio TOP -->
<div id="podio" class="podio">
<h2>🏆 Podio TOP</h2>
<?php foreach($podio as $key => $p): ?>
<div>
    <?= ($key==0?'🥇':($key==1?'🥈':'🥉')) ?> <?= $p['tipo']=='venta'?'V~':'C~' ?> <?= $p['titulo'] ?> — <?= $p['total_reacciones'] ?> reacciones
</div>
<?php endforeach; ?>
</div>

<!-- Productos calientes -->
<div id="productos-calientes">
<h2>🔥 Productos Calientes</h2>
<?php foreach($productos_calientes as $p): ?>
<div class="producto-caliente">
    <?= $p['tipo']=='venta'?'V~':'C~' ?> <?= $p['titulo'] ?> | <?= $p['usuario_ubicacion'] ?>
    <div class="reacciones">Reacciones: <?= $p['total_reacciones'] ?></div>
    <a class="whatsapp" href="https://wa.me/<?= $p['usuario_id'] ?>">WhatsApp</a>
</div>
<?php endforeach; ?>
</div>

<!-- Pizarra principal -->
<div class="pizarra">
    <div class="columna" id="ventas-col">
        <h2>Ventas</h2>
        <?php foreach($ventas as $v): ?>
        <div class="publicacion" data-id="<?= $v['id'] ?>">
            <strong>V~ <?= $v['titulo'] ?></strong>
            <?= substr($v['descripcion'],0,60) ?>... | <?= $v['usuario_ubicacion'] ?><br>
            <div class="reacciones">Reacciones: <span class="contador"><?= json_decode($v['reacciones']) ? count(json_decode($v['reacciones'])) : 0 ?></span></div>
            <button class="reaccionar">🔥 Reaccionar</button>
            <a class="whatsapp" href="https://wa.me/<?= $v['usuario_id'] ?>">WhatsApp</a>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="columna" id="compras-col">
        <h2>Compras</h2>
        <?php foreach($compras as $c): ?>
        <div class="publicacion" data-id="<?= $c['id'] ?>">
            <strong>C~ <?= $c['titulo'] ?></strong>
            <?= substr($c['descripcion'],0,60) ?>... | <?= $c['usuario_ubicacion'] ?><br>
            <div class="reacciones">Reacciones: <span class="contador"><?= json_decode($c['reacciones']) ? count(json_decode($c['reacciones'])) : 0 ?></span></div>
            <button class="reaccionar">🔥 Reaccionar</button>
            <a class="whatsapp" href="https://wa.me/<?= $c['usuario_id'] ?>">WhatsApp</a>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script src="js/main.js"></script>
</body>
</html>
