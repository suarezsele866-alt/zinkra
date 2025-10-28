<?php
session_start();
include("conexion.php");

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$id_usuario = $_SESSION['usuario_id'];
$mensaje = "";

// Obtener los datos actuales del usuario
$sql = "SELECT nombre, correo FROM usuarios WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nuevo_nombre = trim($_POST['nombre']);
    $nuevo_correo = trim($_POST['correo']);
    $nueva_clave = $_POST['clave'];

    if ($nuevo_nombre && $nuevo_correo) {
        if (!empty($nueva_clave)) {
            $clave_hash = password_hash($nueva_clave, PASSWORD_DEFAULT);
            $sql_update = "UPDATE usuarios SET nombre = ?, correo = ?, password = ? WHERE id = ?";
            $stmt_update = $conn->prepare($sql_update);
            $stmt_update->bind_param("sssi", $nuevo_nombre, $nuevo_correo, $clave_hash, $id_usuario);
        } else {
            $sql_update = "UPDATE usuarios SET nombre = ?, correo = ? WHERE id = ?";
            $stmt_update = $conn->prepare($sql_update);
            $stmt_update->bind_param("ssi", $nuevo_nombre, $nuevo_correo, $id_usuario);
        }

        if ($stmt_update->execute()) {
            $mensaje = "Perfil actualizado con éxito.";
        } else {
            $mensaje = "Error al actualizar el perfil.";
        }
    } else {
        $mensaje = "Nombre y correo no pueden estar vacíos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar perfil - ZINKRA</title>
    <style>
        /* === ESTILO FUTURISTA DIFUMINADO AZUL NEÓN === */
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;900&family=Rajdhani:wght@400;600&display=swap');

        body {
            margin: 0;
            font-family: 'Rajdhani', sans-serif;
            background: radial-gradient(circle at 20% 20%, #021222, #010512 60%, #000000 100%);
            color: #e0faff;
            padding: 40px;
            min-height: 100vh;
            overflow-x: hidden;
            backdrop-filter: blur(10px);
        }

        h2 {
            font-family: 'Orbitron', sans-serif;
            text-align: center;
            color: #00d8ff;
            margin-bottom: 30px;
            letter-spacing: 2px;
            text-shadow: 0 0 20px rgba(0, 234, 255, 0.7);
            animation: pulseGlow 4s infinite alternate ease-in-out;
        }

        @keyframes pulseGlow {
            from { text-shadow: 0 0 10px rgba(0, 234, 255, 0.4); }
            to { text-shadow: 0 0 25px rgba(0, 234, 255, 0.8); }
        }

        form {
            max-width: 500px;
            margin: 0 auto;
            background: rgba(0, 25, 45, 0.6);
            padding: 2.5em 3em;
            border-radius: 20px;
            border: 1px solid rgba(0, 234, 255, 0.3);
            box-shadow: 0 0 25px rgba(0, 234, 255, 0.15);
            backdrop-filter: blur(10px);
        }

        label {
            display: block;
            margin: 1.2em 0 0.5em;
            color: #a8d7e6;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 14px 16px;
            margin-bottom: 0.5em;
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

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: rgba(0, 234, 255, 0.6);
            box-shadow: 0 0 0 3px rgba(0, 234, 255, 0.2), 0 0 30px rgba(0, 234, 255, 0.4);
            background: rgba(12, 26, 48, 0.95);
        }

        input::placeholder {
            color: #a8d7e6;
            opacity: 0.6;
        }

        input[type="submit"] {
            width: 100%;
            padding: 14px;
            margin-top: 2em;
            background: linear-gradient(90deg, rgba(0, 234, 255, 0.8), rgba(0, 90, 255, 0.8));
            border: none;
            border-radius: 14px;
            color: #ffffff;
            font-family: 'Rajdhani', sans-serif;
            font-weight: 700;
            font-size: 1.05rem;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 0 25px rgba(0, 234, 255, 0.3);
        }

        input[type="submit"]:hover {
            background: linear-gradient(90deg, rgba(0, 90, 255, 0.9), rgba(0, 234, 255, 0.9));
            transform: scale(1.02);
            box-shadow: 0 0 36px rgba(0, 234, 255, 0.55);
            filter: brightness(1.1);
        }

        .mensaje {
            background-color: rgba(0, 234, 255, 0.1);
            color: #00eaff;
            padding: 12px;
            margin-bottom: 1.5em;
            border-radius: 10px;
            text-align: center;
            border: 1px solid rgba(0, 234, 255, 0.3);
            box-shadow: 0 0 20px rgba(0, 234, 255, 0.2);
            font-size: 0.95rem;
        }

        .btn-volver {
            display: block;
            text-align: center;
            margin: 30px auto 0;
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
        }

        .btn-volver:hover {
            background: linear-gradient(90deg, rgba(80, 80, 100, 0.9), rgba(100, 100, 120, 0.9));
            transform: translateY(-2px);
            box-shadow: 0 0 35px rgba(100, 100, 120, 0.6);
            filter: brightness(1.1);
            color: #ffffff;
        }

        @media (max-width: 600px) {
            body {
                padding: 20px 15px;
            }
            
            form {
                padding: 1.5em;
                margin: 0 10px;
            }
            
            h2 {
                font-size: 1.5rem;
                margin-bottom: 1.5em;
            }
            
            input[type="text"],
            input[type="email"],
            input[type="password"],
            input[type="submit"] {
                padding: 12px 14px;
                font-size: 0.95rem;
            }
            
            .btn-volver {
                width: 90%;
                margin: 30px auto 0;
                padding: 12px;
            }
        }
    </style>

</head>
<body>
    <form method="POST">
        <h2>Editar perfil</h2>

        <?php if ($mensaje): ?>
            <div class="mensaje"><?= htmlspecialchars($mensaje) ?></div>
        <?php endif; ?>

        <label for="nombre">Nombre</label>
        <input type="text" name="nombre" id="nombre" value="<?= htmlspecialchars($usuario['nombre']) ?>" required>

        <label for="correo">Correo</label>
        <input type="email" name="correo" id="correo" value="<?= htmlspecialchars($usuario['correo']) ?>" required>

        <label for="clave">Nueva contraseña (opcional)</label>
        <input type="password" name="clave" id="clave">

        <input type="submit" value="Guardar cambios">
    </form>
    <a href="dashboard.php" class="btn-volver">VOLVER</a>

</body>
</html>