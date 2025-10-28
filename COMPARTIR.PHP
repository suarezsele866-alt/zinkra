<?php
include("conexion.php");

if (!isset($_GET['id'])) {
    echo "ID no especificado.";
    exit();
}

$id_producto = intval($_GET['id']);

$sql = "SELECT nombre, descripcion, precio, stock, imagen, fecha_publicacion 
        FROM productos WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_producto);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    echo "Producto no encontrado.";
    exit();
}

$producto = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($producto['nombre']) ?> - Compartir producto</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 30px;
            text-align: center;
        }
        .producto {
            background: #fff;
            padding: 20px;
            max-width: 500px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        img {
            max-width: 100%;
            border-radius: 10px;
        }
        h1 {
            color: #27ae60;
        }
        p {
            font-size: 1.1em;
        }
    </style>
</head>
<body>
    <div class="producto">
        <h1><?= htmlspecialchars($producto['nombre']) ?></h1>
        <?php if (!empty($producto['imagen'])): ?>
            <img src="<?= htmlspecialchars($producto['imagen']) ?>" alt="Imagen del producto">
        <?php endif; ?>
        <p><strong>Descripción:</strong> <?= htmlspecialchars($producto['descripcion']) ?></p>
        <p><strong>Precio:</strong> $<?= number_format($producto['precio'], 2) ?></p>
        <p><strong>Stock disponible:</strong> <?= intval($producto['stock']) ?></p>
        <p><small>Publicado el: <?= htmlspecialchars($producto['fecha_publicacion']) ?></small></p>
    </div>
    
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>