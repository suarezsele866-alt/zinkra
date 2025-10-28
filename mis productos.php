<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

include("conexion.php");

$id_usuario = $_SESSION['usuario_id'];

$sql = "SELECT id, nombre, descripcion, precio, stock, fecha_publicacion 
        FROM productos WHERE id_usuario = ? ORDER BY fecha_publicacion DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Mis productos - ZINKRA</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;900&family=Rajdhani:wght@400;600&display=swap" rel="stylesheet">
    <style>
    body {
        margin: 0;
        font-family: 'Rajdhani', sans-serif;
        background: radial-gradient(circle at 20% 20%, #020817, #010512 60%, #000000 100%);
        color: #e0faff;
        min-height: 100vh;
        padding: 2em;
    }

    nav {
        background: rgba(0, 15, 30, 0.8);
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(0, 200, 255, 0.2);
        box-shadow: 0 0 25px rgba(0, 200, 255, 0.2);
        position: sticky;
        top: 0;
        z-index: 100;
    }

    nav ul {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        list-style: none;
        margin: 0;
        padding: 0.8em;
    }

    nav li {
        margin: 0 15px;
    }

    nav a {
        color: #00d8ff;
        text-decoration: none;
        font-weight: 700;
        font-family: 'Orbitron', sans-serif;
        letter-spacing: 1px;
        padding: 10px 15px;
        border-radius: 10px;
        transition: 0.3s;
    }

    nav a:hover {
        background: rgba(0, 216, 255, 0.15);
        box-shadow: 0 0 10px rgba(0, 216, 255, 0.3);
    }

    h1 {
        text-align: center;
        font-family: 'Orbitron', sans-serif;
        font-size: 2.4em;
        color: #00e5ff;
        text-shadow: 0 0 20px rgba(0, 216, 255, 0.7);
        margin-top: 1.2em;
        letter-spacing: 2px;
    }

    table {
        width: 95%;
        margin: 2em auto;
        border-collapse: collapse;
        background: rgba(0, 30, 60, 0.6);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 0 25px rgba(0, 216, 255, 0.15);
    }

    thead {
        background: rgba(0, 216, 255, 0.1);
        color: #00d8ff;
        text-transform: uppercase;
        font-weight: bold;
    }

    th, td {
        padding: 15px;
        text-align: center;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        font-size: 1.05em;
    }

    tbody tr:hover {
        background: rgba(0, 216, 255, 0.08);
        transition: 0.3s;
    }

    .acciones a {
        color: #00e0ff;
        font-weight: bold;
        text-decoration: none;
        margin: 0 8px;
        transition: color 0.3s;
    }

    .acciones a:hover {
        color: #66f5ff;
        text-shadow: 0 0 10px #00e0ff;
    }

    p {
        text-align: center;
        font-size: 1.2rem;
        color: #a8d7ff;
    }

    .enlaces {
        text-align: center;
        margin-top: 2em;
    }

    .enlaces a {
        color: #00d8ff;
        font-weight: bold;
        text-decoration: none;
        padding: 8px 15px;
        border-radius: 10px;
        transition: all 0.3s ease;
        border: 1px solid rgba(0, 200, 255, 0.3);
        box-shadow: 0 0 10px rgba(0, 216, 255, 0.1);
    }

    .enlaces a:hover {
        background: rgba(0, 216, 255, 0.15);
        box-shadow: 0 0 20px rgba(0, 216, 255, 0.4);
    }

    .ver-mas {
        color: #00d8ff;
        cursor: pointer;
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        table {
            font-size: 0.9em;
        }

        nav ul {
            flex-direction: column;
            align-items: center;
        }

        h1 {
            font-size: 1.8em;
        }
    }
    </style>
</head>

<body>
    <nav>
        <ul>
            <li><a href="subir_producto.php">Subir producto</a></li>
            <li><a href="editar_perfil.php">Editar perfil</a></li>
            <li><a href="ventas.php">Mis ventas</a></li>
            <li><a href="logout.php">Cerrar sesión</a></li>
        </ul>
    </nav>

    <h1>Mis productos</h1>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($producto = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($producto['nombre']) ?></td>
                    <td><?= htmlspecialchars($producto['descripcion']) ?></td>
                    <td>$<?= number_format($producto['precio'], 0) ?></td>
                    <td><?= intval($producto['stock']) ?></td>
                    <td><?= htmlspecialchars($producto['fecha_publicacion']) ?></td>
                    <td class="acciones">
                        <a href="editar.php?id=<?= $producto['id'] ?>">✏️ Editar</a>
                        <a href="eliminar_producto.php?id=<?= $producto['id'] ?>" onclick="return confirm('¿Eliminar este producto?')">🗑️ Eliminar</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No has subido ningún producto aún.</p>
    <?php endif; ?>

    <p class="enlaces">
        <a href="subir_producto.php">Subir nuevo</a> |
        <a href="dashboard.php">Volver al panel</a>
    </p>

    <script>
    (function(){
        var rows = document.querySelectorAll('table tbody tr');
        rows.forEach(function(row){
            var cell = row.cells[1];
            if (!cell) return;
            var full = (cell.textContent || '').trim();
            var max = 80;
            if (full.length <= max) return;
            var shortText = full.slice(0, max) + '... ';
            var link = document.createElement('a');
            link.href = 'javascript:void(0)';
            link.className = 'ver-mas';
            link.textContent = 'Ver más';
            link.dataset.expanded = '0';
            function renderShort(){
                cell.textContent = shortText;
                cell.appendChild(link);
                link.textContent = 'Ver más';
                link.dataset.expanded = '0';
            }
            function renderFull(){
                cell.textContent = full + ' ';
                cell.appendChild(link);
                link.textContent = 'Ver menos';
                link.dataset.expanded = '1';
            }
            link.addEventListener('click', function(){
                if (link.dataset.expanded === '1') renderShort();
                else renderFull();
            });
            renderShort();
        });
    })();
    </script>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
