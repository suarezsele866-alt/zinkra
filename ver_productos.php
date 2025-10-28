<?php
session_start();
$conexion = new mysqli("localhost", "root", "", "ciberia");
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

// Filtros
$busqueda    = $_GET['busqueda'] ?? '';
$categoria   = $_GET['categoria'] ?? '';
$precio_min  = $_GET['precio_min'] ?? '';
$precio_max  = $_GET['precio_max'] ?? '';

// Consulta
$sql = "SELECT p.*, c.nombre AS categoria_nombre, u.telefono AS telefono_dueno 
        FROM productos p 
        LEFT JOIN categorias c ON p.id_categoria = c.id 
        INNER JOIN usuarios u ON p.id_usuario = u.id 
        WHERE 1";

if (!empty($busqueda)) {
    $busqueda = $conexion->real_escape_string($busqueda);
    $sql .= " AND (
        p.nombre LIKE '%$busqueda%' 
        OR p.descripcion LIKE '%$busqueda%' 
        OR SOUNDEX(p.nombre) = SOUNDEX('$busqueda') 
        OR SOUNDEX(p.descripcion) = SOUNDEX('$busqueda')
    )";
}
if (!empty($categoria)) {
    $categoria = (int)$categoria;
    $sql .= " AND p.id_categoria = $categoria";
}
if (!empty($precio_min)) {
    $precio_min = floatval($precio_min);
    $sql .= " AND p.precio >= $precio_min";
}
if (!empty($precio_max)) {
    $precio_max = floatval($precio_max);
    $sql .= " AND p.precio <= $precio_max";
}

$resultado = $conexion->query($sql);

// Sugerencias
$sugerencias = [];
$sugerencia_query = $conexion->query("SELECT DISTINCT nombre FROM productos ORDER BY nombre LIMIT 100");
while ($row = $sugerencia_query->fetch_assoc()) {
    $sugerencias[] = $row['nombre'];
}

// Total carrito
$totalCarrito = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $totalCarrito += $item['cantidad'] * $item['precio'];
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Explora Productos | ZINKRA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;900&family=Rajdhani:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Rajdhani', sans-serif;
      background: radial-gradient(circle at 20% 20%, #021222, #010512 60%, #000000 100%);
      color: #e0faff;
      overflow-x: hidden;
      backdrop-filter: blur(10px);
      min-height: 100vh;
    }
    .container {
      padding: 2em;
      max-width: 1400px;
      margin: 0 auto;
    }
    h1 {
      font-family: 'Orbitron', sans-serif;
      text-align: center;
      color: #00d8ff;
      text-shadow: 0 0 30px rgba(0, 234, 255, 0.6);
      letter-spacing: 2px;
      margin-bottom: 1.5em;
      font-size: 2.2rem;
    }
    .card {
      background: rgba(0, 25, 45, 0.6);
      border: 1px solid rgba(0, 234, 255, 0.2);
      border-radius: 15px;
      overflow: hidden;
      transition: all 0.3s ease;
      backdrop-filter: blur(8px);
      box-shadow: 0 0 25px rgba(0, 150, 200, 0.1);
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 30px rgba(0, 234, 255, 0.2);
      border-color: rgba(0, 234, 255, 0.4);
    }
    .card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-bottom: 1px solid rgba(0, 200, 255, 0.2);
    }
    .card-body {
      padding: 1.2em;
    }
    .card-title {
      font-family: 'Orbitron', sans-serif;
      color: #00d8ff;
      font-size: 1.2rem;
      margin-bottom: 0.5em;
      text-shadow: 0 0 15px rgba(0, 234, 255, 0.4);
    }
    .card-text {
      color: #a8d7ff;
      font-size: 0.95rem;
      margin-bottom: 1em;
      line-height: 1.5;
    }
    .precio {
      color: #00ffcc;
      font-weight: bold;
      font-size: 1.3rem;
      margin: 0.5em 0;
      text-shadow: 0 0 10px rgba(0, 255, 200, 0.4);
    }
    .btn {
      font-family: 'Rajdhani', sans-serif;
      font-weight: 600;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      border: none;
      transition: all 0.3s ease;
      border-radius: 8px;
      padding: 0.5em 1.2em;
      font-size: 0.9rem;
    }
    .btn-primary {
      background: linear-gradient(90deg, #0077ff, #00c3ff);
      box-shadow: 0 0 15px rgba(0, 195, 255, 0.4);
    }
    .btn-primary:hover {
      background: linear-gradient(90deg, #00c3ff, #0077ff);
      transform: translateY(-2px);
      box-shadow: 0 5px 20px rgba(0, 195, 255, 0.6);
    }
    .btn-outline-success {
      background: transparent;
      border: 1px solid #00e676;
      color: #00e676;
    }
    .btn-outline-success:hover {
      background: rgba(0, 230, 118, 0.1);
      color: #76ff03;
      border-color: #76ff03;
      transform: translateY(-2px);
    }
    .ver-mas {
      color: #00d8ff;
      cursor: pointer;
      font-size: 0.85rem;
      text-decoration: none;
      display: inline-block;
      margin-top: 0.5em;
      transition: all 0.3s ease;
    }
    .ver-mas:hover {
      color: #00a8ff;
      text-shadow: 0 0 10px rgba(0, 200, 255, 0.6);
    }
    .description-list {
      list-style: none;
      padding: 0;
      margin: 0.5em 0 0 1em;
    }
    .description-list li {
      position: relative;
      padding-left: 1.2em;
      margin-bottom: 0.4em;
      color: #a8d7ff;
    }
    .description-list li:before {
      content: '→';
      position: absolute;
      left: 0;
      color: #00d8ff;
      font-size: 0.9em;
    }
    @media (max-width: 768px) {
      .container { padding: 1em; }
      h1 { font-size: 1.8rem; margin-bottom: 1em; }
      .card { margin-bottom: 1.5em; }
    }
  </style>
</head>
<body class="p-4">

<h1 class="text-center mb-4">Explora Productos</h1>

<form method="GET" class="row g-2 mb-4">
    <div class="col-md-3">
        <input list="sugerencias" type="text" name="busqueda" class="form-control" placeholder="Buscar producto..." value="<?= htmlspecialchars($busqueda) ?>">
        <datalist id="sugerencias">
            <?php foreach ($sugerencias as $s): ?>
                <option value="<?= htmlspecialchars($s) ?>">
            <?php endforeach; ?>
        </datalist>
    </div>
    <div class="col-md-2">
        <select name="categoria" class="form-select">
            <option value="">Todas las categorías</option>
            <?php
            $cats = $conexion->query("SELECT * FROM categorias");
            while ($cat = $cats->fetch_assoc()) {
                $selected = ($categoria == $cat['id']) ? "selected" : "";
                echo "<option value='{$cat['id']}' $selected>{$cat['nombre']}</option>";
            }
            ?>
        </select>
    </div>
    <div class="col-md-2">
        <input type="number" name="precio_min" class="form-control" placeholder="Precio mínimo" value="<?= htmlspecialchars($precio_min) ?>">
    </div>
    <div class="col-md-2">
        <input type="number" name="precio_max" class="form-control" placeholder="Precio máximo" value="<?= htmlspecialchars($precio_max) ?>">
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary">Buscar</button>
        <a href="ver_productos.php" class="btn btn-secondary">Limpiar</a>
    </div>
</form>

<div class="mb-3 text-end">
    <a href="carrito.php" class="btn btn-primary">
        🛒 Ver carrito (Total: $<?= number_format($totalCarrito, 0, ',', '.') ?>)
    </a>
</div>

<?php if ($resultado && $resultado->num_rows): ?>
<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
    <?php while ($row = $resultado->fetch_assoc()): ?>
    <div class="col">
        <div class="card h-100 text-white shadow-sm">
            <img src="<?= htmlspecialchars($row['imagen']) ?>" class="card-img-top p-3" alt="Producto">
            <div class="card-body">
                <h6 class="card-title"><?= htmlspecialchars($row['nombre']) ?></h6>
                <div class="card-text small text-light description" data-full="<?= htmlspecialchars($row['descripcion']) ?>"></div>
                <div class="mb-2 precio">$<?= number_format($row['precio'], 0, ',', '.') ?></div>

                <?php
                $telefono = preg_replace('/\D+/', '', (string)$row['telefono_dueno']);
                $mensaje = rawurlencode("Hola, estoy interesado en el producto {$row['nombre']}");
                $link = "https://wa.me/$telefono?text=$mensaje";
                ?>

                <a href="<?= $link ?>" target="_blank" class="btn btn-outline-success btn-sm w-100 mb-2">📱 Consultar producto vía WhatsApp</a>

                <button class="btn btn-primary btn-sm w-100 agregar-btn"
                        data-id="<?= $row['id'] ?>"
                        data-nombre="<?= htmlspecialchars($row['nombre']) ?>"
                        data-precio="<?= $row['precio'] ?>"
                        data-stock="<?= isset($row['stock']) ? (int)$row['stock'] : 0 ?>">🛒 Agregar al carrito</button>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>
<?php else: ?>
<div class="alert alert-warning text-center mt-4">No se encontraron productos.</div>
<?php endif; ?>

<!-- BOTONES VOLVER Y NUEVA -->
<div class="text-start mt-4">
<?php if (isset($_SESSION['usuario_id'])): ?>
    <a href="dashboard.php" class="btn btn-primary">🔙 Volver al panel</a>
<?php else: ?>
    <a href="principal.php" class="btn btn-primary">🔙 Volver</a>
<?php endif; ?>
<a href="logout.php" class="btn btn-secondary" style="margin-left:8px;">🏠 vuelva al inicio/cerrar sesion</a>
</div>

<script>
(function() {
    const MAX_ITEMS = 3;
    document.querySelectorAll('.description').forEach(container => {
        const fullText = container.getAttribute('data-full') || '';
        const parts = fullText.split(/\r?\n|;/).map(t => t.trim()).filter(Boolean);
        const ul = document.createElement('ul');
        ul.className = 'description-list';
        parts.forEach((text, idx) => {
            const li = document.createElement('li');
            li.textContent = text;
            if (idx >= MAX_ITEMS) li.style.display = 'none';
            ul.appendChild(li);
        });
        container.textContent = '';
        container.appendChild(ul);
        if (parts.length > MAX_ITEMS) {
            const link = document.createElement('a');
            link.href = 'javascript:void(0)';
            link.className = 'ver-mas';
            link.textContent = 'Ver más';
            let expanded = false;
            link.addEventListener('click', () => {
                expanded = !expanded;
                [...ul.children].forEach((li, idx) => {
                    if (idx >= MAX_ITEMS) li.style.display = expanded ? '' : 'none';
                });
                link.textContent = expanded ? 'Ver menos' : 'Ver más';
            });
            container.appendChild(link);
        }
    });
})();

document.querySelectorAll('.agregar-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const id = btn.dataset.id;
        const nombre = btn.dataset.nombre;
        const stock = parseInt(btn.dataset.stock || '0');

        let cantidad = prompt(`Ingrese la cantidad para agregar de "${nombre}":`, "1");
        if (cantidad === null) return;
        cantidad = parseInt(cantidad);
        if (isNaN(cantidad) || cantidad < 1) {
            alert("Por favor ingrese una cantidad válida.");
            return;
        }

        if (stock > 0 && cantidad > stock) {
            alert(`No hay para esa disponibilidad. Stock disponible: ${stock}`);
            return;
        }

        fetch('agregar_al_carrito.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id, cantidad })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert(`"${nombre}" fue agregado correctamente al carrito.`);
                location.reload();
            } else {
                alert(data.message || 'Error al agregar al carrito.');
            }
        })
        .catch(() => alert('Error en la conexión al agregar al carrito.'));
    });
});
</script>

</body>
</html>
