<?php
session_start();
include("conexion.php");

// Verificar si hay un ID de producto en la URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "Producto no encontrado.";
    exit();
}

$id_producto = intval($_GET['id']);

// Obtener información del producto
$stmt = $conn->prepare("SELECT id, nombre, descripcion, precio, stock, imagen, fecha_publicacion FROM productos WHERE id = ?");
$stmt->bind_param("i", $id_producto);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    echo "Producto no encontrado.";
    exit();
}

$producto = $resultado->fetch_assoc();

// Manejo del carrito
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agregar'])) {
    $cantidad = max(1, min(intval($_POST['cantidad']), $producto['stock']));

    $item = [
        'id'        => $producto['id'],
        'nombre'    => $producto['nombre'],
        'precio'    => $producto['precio'],
        'cantidad'  => $cantidad
    ];

    $cart = $_SESSION['cart'] ?? [];
    $found = false;

    foreach ($cart as &$c) {
        if ($c['id'] === $item['id']) {
            $c['cantidad'] += $item['cantidad'];
            $found = true;
            break;
        }
    }
    unset($c);

    if (!$found) {
        $cart[] = $item;
    }

    $_SESSION['cart'] = $cart;

    // Redirigir al carrito
    header("Location: carrito.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($producto['nombre']) ?> - Ciberia</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 700px;
            margin: 40px auto;
            background-color: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        img {
            max-width: 100%;
            height: auto;
            display: block;
            margin: 0 auto 20px;
            border-radius: 8px;
        }

        h1 {
            color: #27ae60;
            text-align: center;
            margin-bottom: 15px;
        }

        .precio {
            color: #c0392b;
            font-size: 24px;
            text-align: center;
            margin-bottom: 10px;
        }

        .descripcion {
            font-size: 16px;
            margin: 15px 0;
            color: #555;
        }

        .info-extra {
            font-size: 14px;
            color: #888;
            text-align: center;
        }

        .volver {
            display: block;
            text-align: center;
            margin-top: 30px;
        }

        .volver a {
            text-decoration: none;
            color: #2980b9;
            font-weight: bold;
        }

        .volver a:hover {
            text-decoration: underline;
        }

        .btn {
            padding: 10px 20px;
            background-color: #27ae60;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #1e8449;
        }

        form {
            text-align: center;
            margin-top: 20px;
        }

        input[type="number"] {
            padding: 5px;
            width: 60px;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if (!empty($producto['imagen'])): ?>
            <img src="<?= htmlspecialchars($producto['imagen']) ?>" alt="<?= htmlspecialchars($producto['nombre']) ?>">
        <?php endif; ?>

        <h1><?= htmlspecialchars($producto['nombre']) ?></h1>
        <p class="precio">$<?= number_format($producto['precio'], 0, ',', '.') ?> COP</p>
        <p class="descripcion"><?= nl2br(htmlspecialchars($producto['descripcion'])) ?></p>
        <p class="info-extra">Publicado el <?= htmlspecialchars($producto['fecha_publicacion']) ?> | Stock: <?= intval($producto['stock']) ?></p>

        <?php if ($producto['stock'] > 0): ?>
            <form method="post" action="detalle.php?id=<?= $producto['id'] ?>">
                <label for="cantidad">Cantidad:</label>
                <input type="number" name="cantidad" value="1" min="1" max="<?= $producto['stock'] ?>">
                <button type="submit" name="agregar" class="btn">Agregar al carrito 🛒</button>
            </form>
        <?php else: ?>
            <p style="text-align:center; color: red;">Producto agotado</p>
        <?php endif; ?>

        <div class="volver">
            <a href="PRINCIPAL.HTML">← Volver a la tienda</a> | 
            <a href="carrito.php">🛒 Ver carrito</a>
        </div>
    </div>
</body>
</html>
