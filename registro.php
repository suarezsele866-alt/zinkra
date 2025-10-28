<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>


<?php

include("conexion.php");

$mensaje = "";
$mostrar_form = true;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $correo = $_POST["correo"];
    $telefono = $_POST["telefono"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    // Verificar si el correo ya existe
    $sql_check = "SELECT id FROM usuarios WHERE correo = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("s", $correo);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows > 0) {
        $mensaje = '<div class="error">❌ Este correo ya está registrado.</div>';
    } else {
        $sql = "INSERT INTO usuarios (nombre, correo, telefono, password) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $nombre, $correo, $telefono, $password);

        if ($stmt->execute()) {
            $mensaje = '<div class="success">✅ Registro exitoso. <a href="login.html" class="login-link">Inicia Sesión Aquí</a></div>';
            $mostrar_form = false;
        } else {
            $mensaje = '<div class="error">❌ Error al registrarse.</div>';
        }
        $stmt->close();
    }
    $stmt_check->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro - ZINKRA</title>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;900&family=Rajdhani:wght@400;600&display=swap" rel="stylesheet">
<style>
  body {
    margin: 0;
    font-family: 'Rajdhani', sans-serif;
    background: radial-gradient(circle at 20% 20%, #021222, #010512 60%, #000000 100%);
    color: #e0faff;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
  }

  h2 {
    font-family: 'Orbitron', sans-serif;
    text-align: center;
    color: #00d8ff;
    text-shadow: 0 0 15px #00d8ff, 0 0 30px rgba(0, 234, 255, 0.5);
    margin-bottom: 1.5em;
    letter-spacing: 1px;
  }

  .registro-container {
    background: rgba(0, 25, 45, 0.8);
    padding: 2em;
    border-radius: 12px;
    box-shadow: 0 0 25px rgba(0, 234, 255, 0.6);
    width: 350px;
    text-align: center;
  }

  .registro-container input {
    width: 100%;
    padding: 0.8em;
    margin-bottom: 1em;
    border: none;
    border-radius: 8px;
    background: rgba(30, 60, 90, 0.8);
    color: #e0faff;
    font-weight: 500;
  }

  .registro-container input::placeholder {
    color: #a8d7ff;
  }

  .registro-container button {
    width: 100%;
    padding: 0.8em;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    cursor: pointer;
    background: linear-gradient(90deg, #0077ff, #00c3ff);
    color: black;
    box-shadow: 0 0 15px rgba(0, 195, 255, 0.4);
    margin-bottom: 0.5em;
    transition: all 0.3s ease;
  }

  .registro-container button:hover {
    background: linear-gradient(90deg, #00c3ff, #0077ff);
    box-shadow: 0 5px 20px rgba(0, 195, 255, 0.6);
    transform: translateY(-2px);
  }

  .error, .success {
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 1em;
  }

  .error { background: rgba(255,0,0,0.2); color: #ff4d4d; }
  .success { background: rgba(0,255,0,0.2); color: #00ff99; }

  a.login-link {
    color: #00d8ff;
    font-weight: 600;
    text-decoration: none;
  }

  a.login-link:hover { text-decoration: underline; }
</style>
</head>
<body>
  <div class="registro-container">
    <h2>Registro en ZINKRA</h2>
    <?= $mensaje ?>

    <?php if($mostrar_form): ?>
      <form method="POST">
        <input type="text" name="nombre" placeholder="Nombre completo" required>
        <input type="email" name="correo" placeholder="Correo electrónico" required>
        <input type="tel" name="telefono" placeholder="Teléfono (opcional)">
        <input type="password" name="password" placeholder="Contraseña" required>
        <button type="submit">Registrarse</button>
        <button type="button" onclick="window.location.href='principal.php'">Cancelar</button>
      </form>
    <?php endif; ?>
  </div>
</body>
</html>
