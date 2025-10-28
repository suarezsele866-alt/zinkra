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

// Obtener datos del producto
$stmt = $conn->prepare("SELECT * FROM productos WHERE id = ? AND id_usuario = ?");
$stmt->bind_param("ii", $id_producto, $id_usuario);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    echo "Producto no encontrado o no tienes permiso.";
    exit();
}

$producto = $resultado->fetch_assoc();

// Si el formulario fue enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = floatval($_POST['precio']);
    $stock = intval($_POST['stock']);

    $update = $conn->prepare("UPDATE productos SET nombre=?, descripcion=?, precio=?, stock=? WHERE id=? AND id_usuario=?");
    $update->bind_param("ssdiii", $nombre, $descripcion, $precio, $stock, $id_producto, $id_usuario);
    $update->execute();

    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar producto - Ciberia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
            color: #fff;
        }
        .card {
            background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
            border-radius: 12px;
            border: none;
        }
        .card-header {
            background: transparent;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }
        .btn { border-radius: 8px; }
        .form-control, .form-select, textarea {
            background-color: rgba(70, 125, 129, 1);
            color: #fff;
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,.15);
        }
        label { color: #dbe9ee; font-weight: 500; }
    </style>
</head>
<body class="p-4">
    <div class="container my-4">
        <h1 class="text-center mb-4" style="color:#00d8ff; text-shadow: 0 0 8px #00d8ff;">Editar producto</h1>
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card text-white shadow-sm">
                    <div class="card-body">
                        <form method="post" class="vstack gap-3">
                            <div>
                                <label for="nombre">Nombre</label>
                                <input id="nombre" type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($producto['nombre']) ?>" required>
                            </div>
                            <div>
                                <label for="descripcion">Descripción</label>
                                <textarea id="descripcion" name="descripcion" class="form-control" rows="4" required><?= htmlspecialchars($producto['descripcion']) ?></textarea>
                            </div>
                            <div>
                                <label for="precio">Precio</label>
                                <input id="precio" type="number" name="precio" step="0.01" class="form-control" value="<?= $producto['precio'] ?>" required>
                            </div>
                            <div>
                                <label for="stock">Stock</label>
                                <input id="stock" type="number" name="stock" class="form-control" value="<?= $producto['stock'] ?>" required>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">Guardar cambios</button>
                                <a href="mis productos.php" class="btn btn-secondary">← Volver</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
