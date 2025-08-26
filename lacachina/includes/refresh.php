<?php
session_start();
include "db.php";

// Últimas 5 publicaciones calientes
$productos_calientes = $conn->query("SELECT p.id, p.titulo, p.tipo, u.ubicacion AS usuario_ubicacion, JSON_LENGTH(p.reacciones) AS total_reacciones
FROM publicaciones p
JOIN usuarios u ON p.usuario_id=u.id
WHERE JSON_LENGTH(reacciones) >= 25
ORDER BY total_reacciones DESC
LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

// Top 3 Podio
$podio = $conn->query("SELECT p.id, p.titulo, p.tipo, u.ubicacion AS usuario_ubicacion, JSON_LENGTH(p.reacciones) AS total_reacciones
FROM publicaciones p
JOIN usuarios u ON p.usuario_id=u.id
ORDER BY total_reacciones DESC
LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'productos_calientes' => $productos_calientes,
    'podio' => $podio
]);
?>
