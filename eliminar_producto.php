<?php
session_start();
include("conexion.php");

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    echo "ID de producto no proporcionado.";
    exit();
}

$id_producto = intval($_GET['id']);
$id_usuario = $_SESSION['usuario_id'];

// Verifica que el producto pertenezca al usuario
$stmt = $conn->prepare("SELECT id FROM productos WHERE id = ? AND id_usuario = ?");
$stmt->bind_param("ii", $id_producto, $id_usuario);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    echo "No tienes permiso para eliminar este producto.";
    exit();
}

// Eliminar el producto
$delete = $conn->prepare("DELETE FROM productos WHERE id = ? AND id_usuario = ?");
$delete->bind_param("ii", $id_producto, $id_usuario);
$delete->execute();

// Redirigir de nuevo a la lista
header("Location: dashboard.php");
exit();
?>
