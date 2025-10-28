<?php
// Conexión a MySQL
$host = "localhost";
$db   = "ciberia";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Error de conexión a la base de datos: " . $conn->connect_error);
}

// Procesar borrado de usuario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user_id'])) {
    $delete_user_id = (int) $_POST['delete_user_id'];
    $delete_sql = "DELETE FROM usuarios WHERE id = $delete_user_id";
    if ($conn->query($delete_sql) === TRUE) {
        echo "<div class='alert alert-success'>Usuario borrado correctamente.</div>";
    } else {
        echo "<div class='alert alert-danger'>Error al borrar usuario: " . $conn->error . "</div>";
    }
}

// Consulta usuarios + productos
$sql = "SELECT usuarios.id, usuarios.nombre, usuarios.correo, productos.nombre AS producto_nombre, productos.descripcion, productos.fecha_publicacion
        FROM usuarios
        LEFT JOIN productos ON usuarios.id = productos.id_usuario
        ORDER BY usuarios.nombre, productos.fecha_publicacion DESC";

$result = $conn->query($sql);

$usuarios = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $usuarios[$row['id']]['nombre'] = $row['nombre'];
        $usuarios[$row['id']]['correo'] = $row['correo'];
        if ($row['producto_nombre'] !== null) {
            $usuarios[$row['id']]['productos'][] = [
                'nombre' => $row['producto_nombre'],
                'descripcion' => $row['descripcion'],
                'fecha_publicacion' => $row['fecha_publicacion']
            ];
        } else {
            if (!isset($usuarios[$row['id']]['productos'])) {
                $usuarios[$row['id']]['productos'] = [];
            }
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Usuarios y Productos Subidos</title>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: radial-gradient(circle at top left, #00111a, #000000 80%);
    color: #cceeff;
    font-family: 'Orbitron', sans-serif;
    padding: 40px;
}
h1 {
    text-align: center;
    color: #00eaff;
    text-shadow: 0 0 15px #00eaff, 0 0 25px #0066ff;
    letter-spacing: 3px;
    margin-bottom: 50px;
}
.card {
    background: linear-gradient(145deg, rgba(0, 20, 30, 0.8), rgba(0, 0, 0, 0.9));
    border: 1px solid rgba(0, 255, 255, 0.2);
    border-radius: 15px;
    box-shadow: 0 0 25px rgba(0, 180, 255, 0.15);
    transition: all 0.3s ease;
}
.card:hover {
    transform: scale(1.03);
    box-shadow: 0 0 35px rgba(0, 255, 255, 0.25);
}
.card-header {
    background: rgba(0, 0, 0, 0.7);
    border-bottom: 1px solid rgba(0, 255, 255, 0.2);
    color: #00eaff;
}
.btn {
    font-family: 'Orbitron', sans-serif;
    border-radius: 10px;
    font-weight: bold;
    transition: all 0.3s ease;
}
.btn-primary {
    background: linear-gradient(to right, #0077ff, #00eaff);
    border: none;
}
.btn-danger {
    background: linear-gradient(to right, #ff0044, #990033);
    border: none;
}
.ver-mas {
    color: #00eaff;
    cursor: pointer;
    font-size: 14px;
    text-decoration: underline;
    transition: color 0.3s;
}
.ver-mas:hover {
    color: #66ffff;
}
.oculto {
    display: none;
}
.descripcion-corta {
    max-height: 60px;
    overflow: hidden;
    text-overflow: ellipsis;
}
</style>
</head>
<body>
<div class="container my-4">
<h1>Usuarios y Productos Subidos</h1>

<?php if (!empty($usuarios)): ?>
    <?php foreach ($usuarios as $user_id => $data): ?>
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0"><?= htmlspecialchars($data['nombre']) ?></h5>
                    <small class="text-muted"><?= htmlspecialchars($data['correo']) ?></small>
                </div>
                <form method="post" onsubmit="return confirm('¿Seguro que quieres borrar este usuario?');">
                    <input type="hidden" name="delete_user_id" value="<?= $user_id ?>" />
                    <button type="submit" class="btn btn-danger btn-sm">Borrar</button>
                </form>
            </div>
            <div class="card-body">
                <?php if (empty($data['productos'])): ?>
                    <p class="text-muted">No ha subido ningún producto.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-dark table-hover table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Nombre del Producto</th>
                                    <th>Descripción</th>
                                    <th>Fecha</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $contador = 0;
                                foreach ($data['productos'] as $producto):
                                    $contador++;
                                    $clase = $contador > 3 ? 'oculto' : '';
                                    $descripcion = htmlspecialchars($producto['descripcion']);
                                    $descripcion_corta = strlen($descripcion) > 120 ? substr($descripcion, 0, 120) . "..." : $descripcion;
                                ?>
                                <tr class="<?= $clase ?>">
                                    <td><?= htmlspecialchars($producto['nombre']) ?></td>
                                    <td>
                                        <span class="desc-corta"><?= $descripcion_corta ?></span>
                                        <?php if (strlen($descripcion) > 120): ?>
                                            <span class="desc-completa oculto"><?= nl2br($descripcion) ?></span>
                                            <span class="ver-mas" onclick="toggleDescripcion(this)">Ver más</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($producto['fecha_publicacion']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php if (count($data['productos']) > 3): ?>
                        <p class="ver-mas" onclick="toggleProductos(this)">Ver más</p>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="alert alert-info text-center">No hay usuarios registrados.</div>
<?php endif; ?>

<a href="dashboard.php" class="btn btn-primary">🔙 Volver</a>
</div>

<script>
function toggleProductos(boton) {
    const filas = boton.parentElement.querySelectorAll("tbody tr.oculto");
    const ocultos = Array.from(filas).some(f => f.style.display === "none" || f.style.display === "");
    filas.forEach(f => f.style.display = ocultos ? "table-row" : "none");
    boton.textContent = ocultos ? "Ver menos" : "Ver más";
}

function toggleDescripcion(boton) {
    const corta = boton.parentElement.querySelector(".desc-corta");
    const completa = boton.parentElement.querySelector(".desc-completa");
    const mostrando = completa.style.display === "inline";
    corta.style.display = mostrando ? "inline" : "none";
    completa.style.display = mostrando ? "none" : "inline";
    boton.textContent = mostrando ? "Ver más" : "Ver menos";
}
</script>
</body>
</html>
