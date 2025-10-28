<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

include("conexion.php");

$id_usuario = $_SESSION['usuario_id'];

$sql = "SELECT correo, telefono FROM usuarios WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$stmt->bind_result($correo, $telefono);
$stmt->fetch();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de usuario - ZINKRA</title>
    <style>
        /* === ESTILO FUTURISTA DIFUMINADO AZUL NEÓN === */
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;900&family=Rajdhani:wght@400;600&display=swap');

        body {
            margin: 0;
            font-family: 'Rajdhani', sans-serif;
            background: radial-gradient(circle at 20% 20%, #021222, #010512 60%, #000000 100%);
            color: #e0faff;
            overflow-x: hidden;
            backdrop-filter: blur(10px);
            padding: 20px;
        }

        h1 {
            font-family: 'Orbitron', sans-serif;
            text-align: center;
            font-size: 2.5rem;
            color: #00d8ff;
            letter-spacing: 3px;
            margin: 20px 0 40px;
            text-shadow: 0 0 30px rgba(0, 234, 255, 0.6);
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

        .container {
            max-width: 1200px;
            margin: 0 auto 40px;
            background: rgba(0, 25, 45, 0.5);
            padding: 30px;
            border-radius: 20px;
            border: 1px solid rgba(0, 234, 255, 0.2);
            box-shadow: 0 0 25px rgba(0, 234, 255, 0.15);
            backdrop-filter: blur(10px);
        }

        form input, form select {
            width: 100%;
            padding: 14px 16px;
            margin-bottom: 1.2em;
            border: 1px solid rgba(0, 234, 255, 0.2);
            border-radius: 12px;
            background: rgba(10, 20, 35, 0.9);
            color: #e6fbff;
            font-family: 'Rajdhani', sans-serif;
            font-size: 1rem;
            box-sizing: border-box;
            outline: none;
            transition: all 0.3s ease;
        }

        form input:focus, form select:focus {
            border-color: rgba(0, 234, 255, 0.6);
            box-shadow: 0 0 0 3px rgba(0, 234, 255, 0.2), 0 0 30px rgba(0, 234, 255, 0.4);
            background: rgba(12, 26, 48, 0.95);
        }

        form input::placeholder {
            color: #a8d7e6;
            opacity: 0.8;
        }

        .btn {
            display: inline-block;
            padding: 14px 28px;
            border: none;
            border-radius: 14px;
            font-family: 'Rajdhani', sans-serif;
            font-weight: 700;
            font-size: 1.05rem;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            text-transform: uppercase;
        }

        .btn-primary {
            background: linear-gradient(90deg, rgba(0, 234, 255, 0.8), rgba(0, 90, 255, 0.8));
            color: #ffffff;
            box-shadow: 0 0 25px rgba(0, 234, 255, 0.3);
        }

        .btn-primary:hover {
            background: linear-gradient(90deg, rgba(0, 90, 255, 0.9), rgba(0, 234, 255, 0.9));
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 0 35px rgba(0, 234, 255, 0.6);
            filter: brightness(1.1);
        }

        .btn-success {
            background: linear-gradient(90deg, rgba(0, 200, 100, 0.8), rgba(0, 150, 64, 0.8));
            color: #ffffff;
            box-shadow: 0 0 25px rgba(0, 200, 100, 0.3);
        }

        .btn-success:hover {
            background: linear-gradient(90deg, rgba(0, 180, 90, 0.9), rgba(0, 200, 100, 0.9));
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 0 35px rgba(0, 200, 100, 0.6);
            filter: brightness(1.1);
        }

        .btn-secondary {
            background: linear-gradient(90deg, rgba(100, 100, 120, 0.8), rgba(60, 60, 90, 0.8));
            color: #ffffff;
            box-shadow: 0 0 25px rgba(100, 100, 120, 0.3);
        }

        .btn-secondary:hover {
            background: linear-gradient(90deg, rgba(80, 80, 100, 0.9), rgba(100, 100, 120, 0.9));
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 0 35px rgba(100, 100, 120, 0.6);
            filter: brightness(1.1);
        }

        table {
            width: 100%;
            background: rgba(0, 20, 40, 0.5);
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 0 25px rgba(0, 234, 255, 0.1);
            margin: 20px 0;
        }

        thead {
            background: linear-gradient(90deg, rgba(0, 90, 255, 0.6), rgba(0, 150, 255, 0.6));
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid rgba(0, 200, 255, 0.1);
            vertical-align: middle;
        }

        tbody tr:hover {
            background: rgba(0, 150, 255, 0.1);
        }

        img {
            border-radius: 10px;
            border: 1px solid rgba(0, 200, 255, 0.3);
            box-shadow: 0 0 15px rgba(0, 200, 255, 0.3);
            max-width: 100%;
            height: auto;
        }

        .text-center {
            text-align: center;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                padding: 20px;
                margin: 0 15px 30px;
            }

            h1 {
                font-size: 2rem;
                margin: 15px 0 30px;
            }

            nav li {
                margin: 5px 8px;
            }

            nav a {
                padding: 6px 12px;
                font-size: 0.9rem;
            }

            .btn {
                padding: 12px 20px;
                font-size: 0.95rem;
            }

            th, td {
                padding: 10px 12px;
                font-size: 0.9rem;
            }
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 1.8rem;
            }

            .container {
                padding: 15px;
            }

            nav ul {
                flex-direction: column;
                align-items: center;
            }

            nav li {
                margin: 3px 0;
                width: 100%;
                text-align: center;
            }

            nav a {
                display: block;
                width: 100%;
                box-sizing: border-box;
            }
        }
    </style>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

    
    <h1>¡BIENVENID@, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>!</h1>

    <p><strong>Correo:</strong> <?php echo htmlspecialchars($correo); ?></p>
    <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($telefono); ?></p>

    <nav>
        <ul>
            <?php
                if($_SESSION['rol'] == 'usuario'){
            ?>
              <li><a href="subir_producto.php"><i class="fas fa-upload"></i> Subir producto</a></li>
              <li><a href="mis productos.php"><i class="fas fa-boxes-stacked"></i> Mis productos</a></li>
              <li><a href="editar_perfil.php"><i class="fas fa-user-gear"></i> Editar perfil</a></li>
              <li><a href="logout.php"><i class="fas fa-right-from-bracket"></i> Cerrar sesión</a></li>
              <li><a href="ver_productos.php"><i class="fas fa-store"></i> Tienda</a></li>
            <?php }
            elseif($_SESSION['rol'] == 'admin'){
                ?>
            <li><a href="editar_perfil.php"><i class="fas fa-user-gear"></i>Editar perfil</a></li>
            <li><a href="logout.php"><i class="fas fa-right-from-bracket"></i>Cerrar sesión</a></li>
            
             <li><a href="ver usuarios.php"><i class="fas fa-users"></i>usuarios</a></li>
             <li><a href="ver_productos.php"><i class="fas fa-store"></i> Tienda</a></li>
            <?php    
            } ?>


        </ul>
    </nav>
</body>
</html>
