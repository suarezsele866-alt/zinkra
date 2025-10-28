<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['remove_id'])) {
        $id = (int) $_POST['remove_id'];
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        header('Location: carrito.php');
        exit;
    }

    if (isset($_POST['update_id'], $_POST['quantity'])) {
        $id = (int) $_POST['update_id'];
        $qty = (int) $_POST['quantity'];
        // Validar contra el stock si está disponible en sesión
        if (isset($_SESSION['cart'][$id]['stock'])) {
            $stock = (int) $_SESSION['cart'][$id]['stock'];
            if ($qty > $stock) {
                $_SESSION['error'] = 'No hay para esa disponibilidad. Stock disponible: ' . $stock;
                header('Location: carrito.php');
                exit;
            }
        }
        if ($qty <= 0) {
            if (isset($_SESSION['cart'][$id])) {
                unset($_SESSION['cart'][$id]);
            }
        } else {
            if (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]['cantidad'] = $qty;
            }
        }
        header('Location: carrito.php');
        exit;
    }
}

$total = 0;
$items = $_SESSION['cart'] ?? [];

$whatsappPredeterminado = '573001234567'; // Número general si el vendedor no tiene
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Carrito de Compras | ZINKRA</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;900&family=Rajdhani:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
body{margin:0;font-family:'Rajdhani',sans-serif;background:radial-gradient(circle at 20% 20%,#021222,#010512 60%,#000 100%);color:#e0faff;overflow-x:hidden;backdrop-filter:blur(10px);min-height:100vh;padding:20px 0;}
.container{max-width:1200px;margin:0 auto;padding:20px;}
h1{font-family:'Orbitron',sans-serif;text-align:center;color:#00d8ff;text-shadow:0 0 30px rgba(0,234,255,0.82);letter-spacing:2px;margin:1em 0 1.5em;font-size:2.2rem;}
.table{background:rgba(0,15,30,0.6);border-radius:15px;overflow:hidden;border:1px solid rgba(0,234,255,0.2);box-shadow:0 0 25px rgba(0,150,200,0.1);backdrop-filter:blur(8px);}
.table thead th{background:rgba(0,30,60,0.8);color:#00d8ff;font-family:'Orbitron',sans-serif;font-weight:600;border-bottom:1px solid rgba(0,200,255,0.3);text-transform:uppercase;letter-spacing:1px;padding:15px;}
.table tbody td{vertical-align:middle;border-color:rgba(0,200,255,0.1);padding:15px;color:#a8d7ff;}
.form-control{background:rgba(0,30,50,0.5);border:1px solid rgba(0,200,255,0.3);color:#fff;border-radius:8px;}
.form-control:focus{background:rgba(0,40,70,0.7);border-color:#00d8ff;box-shadow:0 0 15px rgba(0,216,255,0.4);color:#fff;}
.btn{font-family:'Rajdhani',sans-serif;font-weight:600;letter-spacing:0.5px;text-transform:uppercase;border:none;transition:all 0.3s ease;border-radius:8px;padding:8px 16px;font-size:0.9rem;}
.btn-primary{background:linear-gradient(90deg,#0077ff,#00c3ff);box-shadow:0 0 15px rgba(0,195,255,0.4);}
.btn-primary:hover{background:linear-gradient(90deg,#00c3ff,#0077ff);transform:translateY(-2px);box-shadow:0 5px 20px rgba(0,195,255,0.6);}
.btn-danger{background:linear-gradient(90deg,#ff3366,#cc0033);box-shadow:0 0 15px rgba(255,0,60,0.4);}
.btn-danger:hover{background:linear-gradient(90deg,#ff4d80,#ff0033);transform:translateY(-2px);box-shadow:0 5px 20px rgba(255,0,60,0.6);}
.btn-success{background:linear-gradient(90deg,#00cc66,#00ff88);box-shadow:0 0 15px rgba(0,255,136,0.4);}
.btn-success:hover{background:linear-gradient(90deg,#00ff88,#00cc66);transform:translateY(-2px);box-shadow:0 5px 20px rgba(0,255,136,0.6);}
.btn-secondary{background:linear-gradient(90deg,#6666ff,#9999ff);box-shadow:0 0 15px rgba(102,102,255,0.4);}
.btn-secondary:hover{background:linear-gradient(90deg,#9999ff,#6666ff);transform:translateY(-2px);box-shadow:0 5px 20px rgba(102,102,255,0.6);}
.btn-neon-blue{background:linear-gradient(90deg,#00d8ff,#0099ff);color:#001;border:none;box-shadow:0 0 12px rgba(0,216,255,0.6), 0 0 24px rgba(0,153,255,0.35);}
.btn-neon-blue:hover{background:linear-gradient(90deg,#00ffff,#00a8ff);transform:translateY(-2px);box-shadow:0 0 18px rgba(0,240,255,0.8), 0 0 30px rgba(0,168,255,0.55);color:#001;}
.btn-whatsapp{background:linear-gradient(90deg,#25D366,#128C7E);color:white;font-size:0.75rem;padding:0.25rem 0.5rem;margin-top:0.5rem;box-shadow:0 0 10px rgba(37,211,102,0.5);}
.btn-whatsapp:hover{background:linear-gradient(90deg,#128C7E,#25D366);transform:translateY(-2px);box-shadow:0 5px 15px rgba(37,211,102,0.7);color:white;}
.alert{background:rgba(0,30,60,0.8);border:1px solid rgba(0,200,255,0.3);color:#a8d7ff;border-radius:12px;backdrop-filter:blur(8px);}
.alert-info{background:rgba(0,60,100,0.8);border-color:rgba(0,200,255,0.5);}
.alert a{color:#00d8ff;text-decoration:none;font-weight:600;transition:all 0.3s ease;}
.alert a:hover{color:#00a8ff;text-shadow:0 0 10px rgba(0,200,255,0.6);}
.total-row{background:rgba(0,30,60,0.5);font-weight:bold;font-size:1.1em;}
.total-row td{color:#00ffcc !important;text-shadow:0 0 10px rgba(0,255,200,0.4);}
.product-name{position:relative;}
@media(max-width:768px){.container{padding:10px;}h1{font-size:1.8rem;margin:0.5em 0 1em;}.table{display:block;overflow-x:auto;white-space:nowrap;}.btn{padding:6px 12px;font-size:0.85rem;}}
</style>
</head>
<body>
<div class="container">
<h1>🛒 Carrito de Compras</h1>
<div class="mb-3">
    <button type="button" class="btn btn-neon-blue" onclick="history.back()">🔙 Volver</button>
    </div>

<?php if (!empty($_SESSION['error'])): ?>
<div class="alert alert-danger" role="alert">
    <?= htmlspecialchars($_SESSION['error']) ?>
    <?php unset($_SESSION['error']); ?>
    </div>
<?php endif; ?>

<?php if(count($items)>0): ?>
<div class="table-responsive">
<table class="table table-hover">
<thead>
<tr>
<th>Producto</th>
<th>Precio Unitario</th>
<th>Cantidad</th>
<th>Subtotal</th>
<th>Acciones</th>
</tr>
</thead>
<tbody>
<?php 
foreach($items as $id=>$item):
    $subtotal = $item['precio']*$item['cantidad'];
    $total+=$subtotal;
    
    $telefonoVendedor = $item['telefono_vendedor'] ?? $whatsappPredeterminado;
    $nombreVendedor = $item['nombre_vendedor'] ?? 'Vendedor';
    
    $mensajeProducto = rawurlencode("Hola $nombreVendedor, estoy interesado en el producto: ".$item['nombre']." (Cantidad: ".$item['cantidad'].")");
    $waLinkProducto = "https://wa.me/$telefonoVendedor?text=$mensajeProducto";
?>
<tr>
<td class="product-name">
<?= htmlspecialchars($item['nombre']) ?>
<div>
<a href="<?= $waLinkProducto ?>" target="_blank" class="btn btn-whatsapp btn-sm">
<i class="fab fa-whatsapp me-1"></i> Preguntar a <?= htmlspecialchars($nombreVendedor) ?>
</a>
</div>
</td>
<td>$<?= number_format($item['precio'],2) ?></td>
<td style="min-width:200px;">
<form method="post" class="d-flex align-items-center gap-2">
<input type="hidden" name="update_id" value="<?= $id ?>">
<input type="number" name="quantity" value="<?= $item['cantidad'] ?>" min="1" <?= isset($item['stock']) ? 'max="'.(int)$item['stock'].'"' : '' ?> class="form-control" style="width:80px;">
<button type="submit" class="btn btn-primary">Actualizar</button>
</form>
<?php if (isset($item['stock'])): ?>
<div class="small text-muted mt-1">Stock: <?= (int)$item['stock'] ?></div>
<?php endif; ?>
</td>
<td>$<?= number_format($subtotal,2) ?></td>
<td>
<form method="post" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar este producto del carrito?');">
<input type="hidden" name="remove_id" value="<?= $id ?>">
<button type="submit" class="btn btn-danger">Eliminar</button>
</form>
</td>
</tr>
<?php endforeach; ?>
<tr class="total-row">
<td colspan="3" class="text-end fw-bold">Total:</td>
<td colspan="2" class="fw-bold">$<?= number_format($total,2) ?></td>
</tr>
</tbody>
</table>
</div>

<div class="d-flex justify-content-between mt-4">
<a href="ver_productos.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i> Seguir Comprando</a>
</div>

<?php else: ?>
<div class="alert alert-info text-center py-4">
<i class="fas fa-shopping-cart fa-2x mb-3" style="color:#00d8ff;"></i>
<h4 class="alert-heading">Tu carrito está vacío</h4>
<p class="mb-0">Explora nuestros productos y encuentra algo increíble.</p>
<a href="ver_productos.php" class="btn btn-primary mt-3"><i class="fas fa-shopping-bag me-2"></i> Ver Productos</a>
</div>
<?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
