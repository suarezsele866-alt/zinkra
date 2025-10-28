<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.html");
    exit();
}

include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $precio = floatval($_POST['precio'] ?? 0);
    $stock = intval($_POST['stock'] ?? 0);
    $categoria = intval($_POST['categoria'] ?? 0);
    $id_usuario = $_SESSION['usuario_id'];

    // Validación básica
    if ($nombre === '' || $descripcion === '' || $precio <= 0 || $stock < 0 || $categoria <= 0) {
        echo '<div class="message error">❌ Complete todos los campos correctamente</div>';
        exit();
    }

    // Procesar imagen
    if (!isset($_FILES['imagen']) || $_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
        echo '<div class="message error">❌ Debe subir una imagen válida</div>';
        exit();
    }

    $imagen_temp = $_FILES['imagen']['tmp_name'];
    $imagen_nombre = 'productos/' . uniqid() . '_' . basename($_FILES['imagen']['name']);

    if (!file_exists('productos')) {
        mkdir('productos', 0777, true);
    }

    if (!move_uploaded_file($imagen_temp, $imagen_nombre)) {
        echo '<div class="message error">❌ Error al subir la imagen</div>';
        exit();
    }

    // Guardar en la base de datos
    $sql = "INSERT INTO productos (nombre, descripcion, precio, stock, imagen, id_categoria, id_usuario) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo '<div class="message error">❌ Error de preparación SQL: '.$conn->error.'</div>';
        exit();
    }

    $stmt->bind_param("ssdisii", $nombre, $descripcion, $precio, $stock, $imagen_nombre, $categoria, $id_usuario);

    if ($stmt->execute()) {
        echo '<div class="message success">✅ Producto guardado correctamente</div>';
    } else {
        // Si hay error, borrar la imagen subida
        if (file_exists($imagen_nombre)) unlink($imagen_nombre);
        echo '<div class="message error">❌ Error al guardar en la base de datos: '.$stmt->error.'</div>';
    }

    $stmt->close();
    $conn->close();
} else {
    echo '<div class="message error">❌ Acceso inválido</div>';
}
?>
