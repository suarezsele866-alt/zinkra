<?php
session_start();

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['id']) || !isset($data['cantidad'])) {
    echo json_encode(['success' => false, 'message' => 'Datos inválidos.']);
    exit;
}

$id = intval($data['id']);
$cantidad = intval($data['cantidad']);

if ($id <= 0 || $cantidad <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID o cantidad inválidos.']);
    exit;
}

// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "ciberia");
if ($conexion->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Error de conexión a la base de datos.']);
    exit;
}

// Obtener el producto, teléfono del dueño y stock
$stmt = $conexion->prepare("
    SELECT p.id, p.nombre, p.precio, p.imagen, p.stock, u.telefono AS telefono_dueno
    FROM productos p
    INNER JOIN usuarios u ON p.id_usuario = u.id
    WHERE p.id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$producto = $result->fetch_assoc();

if (!$producto) {
    echo json_encode(['success' => false, 'message' => 'Producto no encontrado.']);
    exit;
}

// Inicializar carrito si no existe
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Validar contra stock disponible considerando lo ya agregado
$existente = isset($_SESSION['cart'][$id]) ? (int)$_SESSION['cart'][$id]['cantidad'] : 0;
$nuevoTotal = $existente + $cantidad;
if ($nuevoTotal > (int)$producto['stock']) {
    echo json_encode(['success' => false, 'message' => 'No hay para esa disponibilidad. Stock disponible: ' . (int)$producto['stock']]);
    exit;
}

// Agregar o actualizar cantidad respetando el stock
if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]['cantidad'] = $nuevoTotal;
    $_SESSION['cart'][$id]['stock'] = (int)$producto['stock'];
} else {
    $_SESSION['cart'][$id] = [
        'id' => $producto['id'],
        'nombre' => $producto['nombre'],
        'precio' => $producto['precio'],
        'cantidad' => $cantidad,
        'telefono_dueno' => $producto['telefono_dueno'],
        'imagen' => $producto['imagen'],
        'stock' => (int)$producto['stock']
    ];
}

echo json_encode(['success' => true]);
