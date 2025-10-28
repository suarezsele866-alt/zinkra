<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

include("conexion.php");

$id_usuario = $_SESSION['usuario_id'];

$sql = "SELECT id, fecha_venta, total FROM ventas WHERE id_usuario = ? ORDER BY fecha_venta DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Mis Ventas - zinkra</title>
    <style>
        /* === ESTILO FUTURISTA DIFUMINADO AZUL NEÓN === */
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;900&family=Rajdhani:wght@400;600&display=swap');

        body {
            margin: 0;
            font-family: 'Rajdhani', sans-serif;
            background: radial-gradient(circle at 20% 20%, #021222, #010512 60%, #000000 100%);
            color: #e0faff;
            padding: 20px;
            min-height: 100vh;
            overflow-x: hidden;
            backdrop-filter: blur(10px);
        }

        h1 {
            font-family: 'Orbitron', sans-serif;
            text-align: center;
            color: #00d8ff;
            margin: 30px 0;
            letter-spacing: 2px;
            text-shadow: 0 0 20px rgba(0, 234, 255, 0.7);
            animation: pulseGlow 4s infinite alternate ease-in-out;
        }

        @keyframes pulseGlow {
            from { text-shadow: 0 0 10px rgba(0, 234, 255, 0.4); }
            to { text-shadow: 0 0 25px rgba(0, 234, 255, 0.8); }
        }

        nav {
            background: rgba(0, 10, 25, 0.6);
            padding: 1em 0;
            border-bottom: 1px solid rgba(0, 200, 255, 0.3);
            box-shadow: 0 0 25px rgba(0, 234, 255, 0.15);
            backdrop-filter: blur(8px);
            margin-bottom: 30px;
        }

        nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
        }

        nav li {
            margin: 5px 15px;
        }

        nav a {
            text-decoration: none;
            color: #cfefff;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-family: 'Rajdhani', sans-serif;
        }

        nav a:hover {
            color: #00eaff;
            text-shadow: 0 0 12px rgba(0, 234, 255, 0.8);
            transform: translateY(-2px);
        }

        nav a.active {
            color: #00eaff;
            border-bottom: 2px solid rgba(0, 234, 255, 0.5);
            padding-bottom: 6px;
        }

        .volver {
            display: block;
            text-align: center;
            margin: 20px auto 30px;
            text-decoration: none;
            background: linear-gradient(90deg, rgba(100, 100, 120, 0.8), rgba(60, 60, 90, 0.8));
            padding: 12px 28px;
            border-radius: 14px;
            color: #ffffff;
            font-family: 'Rajdhani', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            box-shadow: 0 0 25px rgba(100, 100, 120, 0.3);
            width: max-content;
            border: none;
            cursor: pointer;
        }

        .volver:hover {
            background: linear-gradient(90deg, rgba(80, 80, 100, 0.9), rgba(100, 100, 120, 0.9));
            transform: translateY(-2px);
            box-shadow: 0 0 35px rgba(100, 100, 120, 0.6);
            filter: brightness(1.1);
            color: #ffffff;
        }

        table {
            width: 95%;
            max-width: 1200px;
            margin: 20px auto;
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 15px;
            overflow: hidden;
            background: rgba(0, 25, 45, 0.6);
            border: 1px solid rgba(0, 234, 255, 0.2);
            box-shadow: 0 0 25px rgba(0, 234, 255, 0.1);
        }

        thead {
            background: linear-gradient(90deg, rgba(0, 90, 255, 0.6), rgba(0, 150, 255, 0.6));
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        th, td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid rgba(0, 200, 255, 0.1);
            vertical-align: middle;
        }

        tbody tr:hover {
            background: rgba(0, 150, 255, 0.1);
        }

        p {
            text-align: center;
            font-size: 1.2rem;
            margin: 40px 0;
            color: #a8d7e6;
            padding: 20px;
            background: rgba(10, 20, 35, 0.5);
            border-radius: 10px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            border: 1px solid rgba(0, 234, 255, 0.2);
        }

        @media (max-width: 768px) {
            body {
                padding: 15px 10px;
            }
            
            h1 {
                font-size: 1.8rem;
                margin: 20px 0;
            }
            
            nav a {
                padding: 6px 12px;
                font-size: 0.9rem;
            }
            
            table {
                width: 100%;
                font-size: 0.9rem;
            }
            
            th, td {
                padding: 10px 8px;
            }
            
            .volver {
                width: 90%;
                padding: 10px;
                font-size: 0.95rem;
            }
        }
    </style>
</head>
<body>

    


   <nav>
    <ul>
        <li><a href="subir_producto.php">Subir nuevo producto</a></li>
        <li><a href="mis productos.php">Mis productos</a></li>
        <li><a href="editar_perfil.php">Editar perfil</a></li>
        <li><a href="logout.php">Cerrar sesión</a></li>
        <li><a href="ventas.php">Mis ventas</a></li>
    </ul>
</nav>

<a href="dashboard.php" class="volver">⬅ Volver al panel</a>

<h1>Mis ventas</h1>


    <?php if ($result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <nav>
       
                    <th>ID Venta</th>
                    <th>Fecha de venta</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php while($fila = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $fila['id']; ?></td>
                    <td><?php echo $fila['fecha_venta']; ?></td>
                    <td>$<?php echo number_format($fila['total'], 2); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No tienes ventas registradas aún.</p>
    <?php endif; ?>

    
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
