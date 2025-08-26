<?php
session_start();
include "db.php";

if(!isset($_SESSION['usuario'])) exit;

if(isset($_POST['id'])){
    $pub_id = $_POST['id'];
    $user_id = $_SESSION['usuario'];

    // Obtener la publicación
    $stmt = $conn->prepare("SELECT reacciones FROM publicaciones WHERE id=?");
    $stmt->execute([$pub_id]);
    $pub = $stmt->fetch(PDO::FETCH_ASSOC);

    $reacciones = $pub['reacciones'] ? json_decode($pub['reacciones'], true) : [];
    
    // Evitar que el mismo usuario reaccione más de una vez
    if(!in_array($user_id, $reacciones)){
        $reacciones[] = $user_id;
        $stmt = $conn->prepare("UPDATE publicaciones SET reacciones=? WHERE id=?");
        $stmt->execute([json_encode($reacciones), $pub_id]);
    }

    echo count($reacciones);
}
?>
