<?php
include "db.php";

// Tiempo límite para trending (últimos 5 minutos)
$limite_tiempo = date("Y-m-d H:i:s", strtotime("-5 minutes"));

// Ventas
$ventas = $conn->query("SELECT p.*, u.nombre, u.ubicacion AS usuario_ubicacion,
    JSON_LENGTH(p.reacciones) AS total_reacciones,
    (SELECT COUNT(*) FROM JSON_TABLE(p.reacciones,'$[*]')) AS reacciones_ultimos5
    FROM publicaciones p 
    JOIN usuarios u ON p.usuario_id=u.id 
    ORDER BY fecha_publicacion DESC 
    LIMIT 20")->fetchAll(PDO::FETCH_ASSOC);

// Compras
$compras = $conn->query("SELECT p.*, u.nombre, u.ubicacion AS usuario_ubicacion,
    JSON_LENGTH(p.reacciones) AS total_reacciones,
    (SELECT COUNT(*) FROM JSON_TABLE(p.reacciones,'$[*]')) AS reacciones_ultimos5
    FROM publicaciones p 
    JOIN usuarios u ON p.usuario_id=u.id 
    ORDER BY fecha_publicacion DESC 
    LIMIT 20")->fetchAll(PDO::FETCH_ASSOC);

// Generar HTML
function generarHTML($publicaciones){
    $html = '';
    foreach($publicaciones as $p){
        $reacciones = json_decode($p['reacciones']) ? count(json_decode($p['reacciones'])) : 0;
        $trending = $reacciones >= 10 ? "style='border:2px solid #ff5722;'" : "";
        $html .= "<div class='publicacion' data-id='{$p['id']}' $trending>
            <strong>" . ($p['tipo']=='venta'?'V~':'C~') . " {$p['titulo']}</strong>
            " . substr($p['descripcion'],0,60) . "... | {$p['usuario_ubicacion']}<br>
            <div class='reacciones'>Reacciones: <span class='contador'>{$reacciones}</span></div>
            <button class='reaccionar'>🔥 Reaccionar</button>
            <a class='whatsapp' href='https://wa.me/{$p['usuario_id']}'>WhatsApp</a>
        </div>";
    }
    return $html;
}

echo json_encode([
    'ventas' => generarHTML($ventas),
    'compras' => generarHTML($compras)
]);
