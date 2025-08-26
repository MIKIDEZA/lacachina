<?php
session_start();
include "../includes/db.php";

// Verificar que el usuario esté logueado
if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit;
}

// Obtener datos del usuario
$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id=?");
$stmt->execute([$_SESSION['usuario']]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Manejo del formulario
if(isset($_POST['publicar'])){
    $tipo = $_POST['tipo']; // venta o tienda
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $ubicacion = $usuario['ubicacion'];
    
    // Calcular monedas necesarias
    $monedas_necesarias = $tipo == 'tienda' ? 200 : 25;

    if($usuario['monedas'] < $monedas_necesarias){
        $error = "No tienes suficientes Cachis. Recarga para publicar.";
    } else {
        // Subida de fotos
        $fotos = [];
        if(!empty($_FILES['fotos']['name'][0])){
            foreach($_FILES['fotos']['tmp_name'] as $key => $tmp_name){
                $nombre_archivo = time()."_".$_FILES['fotos']['name'][$key];
                move_uploaded_file($tmp_name, "../uploads/".$nombre_archivo);
                $fotos[] = $nombre_archivo;
            }
        }

        $stmt = $conn->prepare("INSERT INTO publicaciones (usuario_id,tipo,titulo,descripcion,precio,ubicacion,fotos,monedas_gastadas) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->execute([
            $usuario['id'],
            $tipo,
            $titulo,
            $descripcion,
            $precio,
            $ubicacion,
            json_encode($fotos),
            $monedas_necesarias
        ]);

        // Restar monedas
        $nuevo_saldo = $usuario['monedas'] - $monedas_necesarias;
        $conn->prepare("UPDATE usuarios SET monedas=? WHERE id=?")->execute([$nuevo_saldo, $usuario['id']]);

        // Guardar transacción
        $conn->prepare("INSERT INTO transacciones_monedas (usuario_id,cantidad,motivo) VALUES (?,?,?)")
             ->execute([$usuario['id'], $monedas_necesarias, "Publicación $tipo"]);

        $success = "Publicación realizada correctamente!";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Publicar - La Cachina</title>
<link rel="stylesheet" href="../styles.css">
</head>
<body>
<h1>Publicar producto o tienda</h1>
<p>Monedas disponibles: <?= $usuario['monedas'] ?></p>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
<?php if(isset($success)) echo "<p style='color:green;'>$success</p>"; ?>

<form method="POST" enctype="multipart/form-data">
    <label>Tipo de publicación:</label><br>
    <select name="tipo" required>
        <option value="venta">Venta individual (25 Cachis)</option>
        <option value="tienda">Tienda completa (200 Cachis)</option>
    </select><br><br>

    <input type="text" name="titulo" placeholder="Título del producto" required><br><br>
    <textarea name="descripcion" placeholder="Descripción" required></textarea><br><br>
    <input type="number" name="precio" placeholder="Precio (S/.)" required><br><br>
    <label>Fotos del producto:</label><br>
    <input type="file" name="fotos[]" multiple><br><br>

    <button type="submit" name="publicar">Publicar</button>
</form>

<a href="../index.php">Volver a la Pizarra</a>
</body>
</html>
