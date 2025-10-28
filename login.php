<?php
session_start();
include("conexion.php");

$mensaje_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST["correo"];
    $password = $_POST["password"];

    // Buscar usuario por correo
    $sql = "SELECT id, password, nombre, rol FROM usuarios WHERE correo = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        $stmt->bind_result($id, $hash_password, $nombre, $rol);
        $stmt->fetch();

        // Verificar contraseña
        if (password_verify($password, $hash_password)) {
            $_SESSION['logueado'] = true;
            $_SESSION['usuario_id'] = $id;
            $_SESSION['usuario_nombre'] = $nombre;
            $_SESSION['rol'] = $rol;
            header("Location: dashboard.php");
            exit();
        } else {
            $mensaje_error = "❌ Contraseña incorrecta. Por favor, vuelve a intentar.";
            header("Location: login.html?error=pwd");
            exit();
        }
    } else {
        $mensaje_error = "❌ Usuario no encontrado. Por favor, vuelve a intentar.";
        header("Location: login.html?error=user");
        exit();
    }

    $stmt->close();
    $conn->close();
}
?>
