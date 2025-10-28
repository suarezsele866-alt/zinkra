<?php

session_start();
include("conexion.php");

// Verificar si el usuario está autenticado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Recoger y sanitizar entradas
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $precio_raw = trim($_POST['precio'] ?? '0');
    $precio_raw = str_replace(',', '.', $precio_raw); // aceptar coma decimal
    $precio = (float)$precio_raw;
    $stock = (int)($_POST['stock'] ?? 0);
    // Mapear el campo de formulario 'categoria' a id_categoria (int o NULL)
    $categoria_raw = trim($_POST['categoria'] ?? '');
    $id_categoria = ($categoria_raw === '') ? null : (int)$categoria_raw;

    // Validaciones básicas
    if ($nombre === '' || $precio <= 0 || $stock < 0) {
        echo "<script>alert('⚠️ Verifica los campos obligatorios (nombre, precio, stock).'); window.history.back();</script>";
        exit;
    }

    if (!isset($_FILES['imagen']) || $_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
        echo "<script>alert('⚠️ No se subió ninguna imagen o hubo un error al cargarla.'); window.history.back();</script>";
        exit;
    }

    // Validar tipo y tamaño de imagen (ej. max 5MB)
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $file_type = mime_content_type($_FILES['imagen']['tmp_name']);
    $max_size = 5 * 1024 * 1024;

    if (!in_array($file_type, $allowed_types)) {
        echo "<script>alert('⚠️ Tipo de archivo no permitido. Solo imágenes JPG, PNG, GIF o WEBP.'); window.history.back();</script>";
        exit;
    }

    if ($_FILES['imagen']['size'] > $max_size) {
        echo "<script>alert('⚠️ La imagen supera el tamaño máximo de 5MB.'); window.history.back();</script>";
        exit;
    }

    // Preparar carpeta de destino
    $carpeta_destino = __DIR__ . DIRECTORY_SEPARATOR . "productos" . DIRECTORY_SEPARATOR;
    if (!file_exists($carpeta_destino)) {
        if (!mkdir($carpeta_destino, 0777, true)) {
            echo "<script>alert('⚠️ No se pudo crear la carpeta de destino para las imágenes.'); window.history.back();</script>";
            exit;
        }
    }

    // Generar nombre seguro para la imagen
    $ext = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
    $nombre_archivo = bin2hex(random_bytes(8)) . "." . $ext;
    $ruta_destino_fs = $carpeta_destino . $nombre_archivo; // ruta en servidor
    $ruta_destino_bd = "productos/" . $nombre_archivo; // ruta a guardar en BD (web relative)

    if (!move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta_destino_fs)) {
        echo "<script>alert('⚠️ Error al mover la imagen al servidor.'); window.history.back();</script>";
        exit;
    }

    // Guardar en base de datos según la estructura: id_usuario, id_categoria (NULL permitido), nombre, descripcion (NULL permitido), precio, stock, imagen, fecha_publicacion (NOW), vendido
    $sql = "INSERT INTO productos (id_usuario, id_categoria, nombre, descripcion, precio, stock, imagen, fecha_publicacion, vendido)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), ?)";

    if (!($stmt = $conn->prepare($sql))) {
        // eliminar archivo subido si falla la consulta
        @unlink($ruta_destino_fs);
        echo "<script>alert('❌ Error en la consulta a la base de datos.'); window.history.back();</script>";
        exit;
    }

    // Tipos: i (int) - s (string) - d (double)
    // id_usuario (i), id_categoria (i|NULL), nombre (s), descripcion (s|NULL), precio (d), stock (i), imagen (s), vendido (i)
    $vendido = 0;
    $stmt->bind_param("iissdisi", $usuario_id, $id_categoria, $nombre, $descripcion, $precio, $stock, $ruta_destino_bd, $vendido);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        echo "<script>
                alert('✅ Producto subido correctamente.');
                window.location.href = 'mis productos.php';
              </script>";
        exit;
    } else {
        // eliminar archivo subido si falla el insert
        @unlink($ruta_destino_fs);
        $stmt->close();
        $conn->close();
        echo "<script>alert('❌ Error al guardar el producto en la base de datos.'); window.history.back();</script>";
        exit;
    }
}

// Cargar categorías para el selector
$categorias = [];
$resCats = $conn->query("SELECT id, nombre FROM categorias ORDER BY nombre");
if ($resCats) {
    while ($row = $resCats->fetch_assoc()) { $categorias[] = $row; }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ZINKRA | Subir producto</title>
  <style>
    /* === ESTILO PRINCIPAL INCLUIDO === */
    @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;900&family=Rajdhani:wght@400;600&display=swap');

    :root {
      --accent: #00d8ff;
      --accent-strong: #00eaff;
      --bg1: #021222;
      --bg2: #010512;
    }

    body {
      margin: 0;
      font-family: 'Rajdhani', sans-serif;
      background: radial-gradient(circle at 20% 20%, var(--bg1), var(--bg2) 60%, #000000 100%);
      color: #e0faff;
      overflow-x: hidden;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
    }

    header {
      background: rgba(0, 10, 25, 0.6);
      padding: 1.5em 2em;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 1px solid rgba(0, 200, 255, 0.3);
      box-shadow: 0 0 25px rgba(0, 234, 255, 0.15);
      backdrop-filter: blur(8px);
    }

    .logo img {
      width: 64px;
      height: 64px;
      border-radius: 50%;
      border: 2px solid rgba(0, 234, 255, 0.7);
      box-shadow: 0 0 20px rgba(0, 234, 255, 0.5);
    }

    header h1 {
      font-family: 'Orbitron', sans-serif;
      margin: 0;
      font-size: 1.6rem;
      letter-spacing: 3px;
      color: var(--accent);
      text-shadow: 0 0 30px rgba(0, 234, 255, 0.6);
    }

    header nav a {
      color: #cfefff;
      margin-left: 18px;
      text-decoration: none;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 1px;
      transition: all 0.3s ease;
    }

    header nav a:hover {
      color: var(--accent-strong);
      text-shadow: 0 0 12px rgba(0, 234, 255, 0.8);
    }

    header nav a.active {
      color: var(--accent-strong);
      border-bottom: 2px solid rgba(0, 234, 255, 0.5);
      padding-bottom: 4px;
    }

    /* Contenedor principal */
    .container {
      max-width: 980px;
      margin: 40px auto;
      padding: 20px;
    }

    .panel {
      background: rgba(0, 25, 45, 0.45);
      border: 1px solid rgba(0, 234, 255, 0.12);
      border-radius: 16px;
      padding: 28px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.6);
      backdrop-filter: blur(10px);
    }

    .panel h2 {
      margin-top: 0;
      color: var(--accent);
      font-family: 'Orbitron', sans-serif;
      text-shadow: 0 0 12px rgba(0, 234, 255, 0.4);
    }

    .form-grid {
      display: grid;
      grid-template-columns: 1fr 320px;
      gap: 20px;
      align-items: start;
    }

    @media (max-width: 900px) {
      .form-grid { grid-template-columns: 1fr; }
    }

    label { display: block; color: #cfefff; font-weight: 600; margin-bottom: 6px; }
    input[type="text"], input[type="number"], textarea, select {
      width: 100%;
      padding: 10px 12px;
      border-radius: 10px;
      border: 1px solid rgba(0,200,255,0.12);
      background: rgba(0,0,0,0.25);
      color: #eafcff;
      outline: none;
      box-shadow: inset 0 0 10px rgba(0,0,0,0.25);
    }

    input[type="file"] {
      color: #eafcff;
    }

    textarea { min-height: 120px; resize: vertical; }

    .preview {
      text-align: center;
      border-radius: 12px;
      padding: 12px;
      background: rgba(0, 10, 18, 0.35);
      border: 1px dashed rgba(0,234,255,0.08);
    }

    .preview img {
      max-width: 100%;
      border-radius: 8px;
      display:block;
      margin: 0 auto 10px;
      box-shadow: 0 6px 24px rgba(0,0,0,0.6);
    }

    .btn-primary {
      background: linear-gradient(90deg, rgba(0, 234, 255, 0.9), rgba(0, 90, 255, 0.9));
      color: #fff;
      padding: 12px 20px;
      border: none;
      border-radius: 12px;
      font-weight: 700;
      cursor: pointer;
      box-shadow: 0 8px 30px rgba(0,234,255,0.12);
      transition: transform .18s ease, box-shadow .18s ease;
    }
    .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 12px 50px rgba(0,234,255,0.2); }

    footer {
      background-color: rgba(0, 0, 10, 0.8);
      text-align: center;
      padding: 18px;
      font-size: 0.95rem;
      color: #9eeeff;
      margin-top: 40px;
      border-top: 1px solid rgba(0, 234, 255, 0.12);
    }

    .small-note { color: #bfe9ff; font-size: .95rem; margin-top: 8px; }
  </style>
</head>
<body>

  <header>
    <div class="logo">
      <img src="cce23eff-b6d0-477c-a695-59ee26cc2638.jpg" alt="Logo ZINKRA">
    </div>
    <h1>ZINKRA</h1>
    <nav>
      <a href="principal.php">Inicio</a>
      <?php
        if (!isset($_SESSION['logueado']) || $_SESSION['logueado'] !== true) {
            echo "<a href='registro.html'>Registrarse</a>";
            echo "<a href='login.html'>Iniciar Sesión</a>";
        } else {
            echo "<a href='dashboard.php'>Volver al panel</a>";
            echo "<a href='logout.php'>Cerrar sesión</a>";
        }
      ?>
    </nav>
  </header>

  <main class="container">
    <div class="panel">
      <h2>Subir producto</h2>
      <p class="small-note">Completa los datos del producto. La imagen máxima es 5MB (JPG, PNG, GIF, WEBP).</p>

      <form action="subir_producto.php" method="post" enctype="multipart/form-data" id="uploadForm">
        <div class="form-grid">
          <div>
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" required>

            <label for="descripcion" style="margin-top:12px;">Descripción</label>
            <textarea id="descripcion" name="descripcion" rows="6"></textarea>

            <label for="precio" style="margin-top:12px;">Precio</label>
            <input type="number" id="precio" name="precio" step="0.01" required>

            <label for="stock" style="margin-top:12px;">Stock</label>
            <input type="number" id="stock" name="stock" required>

            <label for="categoria" style="margin-top:12px;">Categoría</label>
            <select id="categoria" name="categoria">
              <option value="">Sin categoría</option>
              <?php foreach ($categorias as $c): ?>
                <option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div>
            <div class="preview" id="previewBox">
              <img id="previewImg" src="productos/placeholder.png" alt="Vista previa">
              <div class="small-note">Vista previa de la imagen</div>
            </div>

            <label for="imagen" style="margin-top:12px;">Imagen</label>
            <input type="file" id="imagen" name="imagen" accept="image/*" required>

            <div style="margin-top:16px; display:flex; gap:10px; align-items:center;">
              <button type="submit" class="btn-primary">Subir producto</button>
              <a href="mis_productos.php" class="btn-primary" style="background:transparent; border:1px solid rgba(0,234,255,0.12); padding:10px 14px; text-decoration:none; display:inline-block;">Mis productos</a>
            </div>
          </div>
        </div>
      </form>
    </div>
  </main>

  <footer>
    &copy; 2025 ZINKRA. Todos los derechos reservados.
  </footer>

  <script>
    (function(){
      // resaltar link activo
      var links = document.querySelectorAll('header nav a');
      var current = (location.pathname.split('/').pop() || '').toLowerCase();
      if (!current) current = 'principal.php';
      links.forEach(function(a){
        var href = (a.getAttribute('href') || '').split('?')[0].split('#')[0].toLowerCase();
        if (href === '' || href === '#') href = 'principal.php';
        if (href === current) {
          a.classList.add('active');
          a.setAttribute('aria-current', 'page');
        }
      });

      // preview de imagen
      var input = document.getElementById('imagen');
      var img = document.getElementById('previewImg');
      input.addEventListener('change', function(){
        var file = this.files && this.files[0];
        if (!file) return;
        if (!file.type.startsWith('image/')) return;
        var reader = new FileReader();
        reader.onload = function(e){ img.src = e.target.result; };
        reader.readAsDataURL(file);
      });
    })();
  </script>

</body>
</html>
```// filepath: c:\xampp\htdocs\p\subir_producto.php
<?php
session_start();
include("conexion.php");

// Verificar si el usuario está autenticado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Recoger y sanitizar entradas
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $precio_raw = trim($_POST['precio'] ?? '0');
    $precio_raw = str_replace(',', '.', $precio_raw); // aceptar coma decimal
    $precio = (float)$precio_raw;
    $stock = (int)($_POST['stock'] ?? 0);
    // Mapear el campo de formulario 'categoria' a id_categoria (int o NULL)
    $categoria_raw = trim($_POST['categoria'] ?? '');
    $id_categoria = ($categoria_raw === '') ? null : (int)$categoria_raw;

    // Validaciones básicas
    if ($nombre === '' || $precio <= 0 || $stock < 0) {
        echo "<script>alert('⚠️ Verifica los campos obligatorios (nombre, precio, stock).'); window.history.back();</script>";
        exit;
    }

    if (!isset($_FILES['imagen']) || $_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
        echo "<script>alert('⚠️ No se subió ninguna imagen o hubo un error al cargarla.'); window.history.back();</script>";
        exit;
    }

    // Validar tipo y tamaño de imagen (ej. max 5MB)
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $file_type = mime_content_type($_FILES['imagen']['tmp_name']);
    $max_size = 5 * 1024 * 1024;

    if (!in_array($file_type, $allowed_types)) {
        echo "<script>alert('⚠️ Tipo de archivo no permitido. Solo imágenes JPG, PNG, GIF o WEBP.'); window.history.back();</script>";
        exit;
    }

    if ($_FILES['imagen']['size'] > $max_size) {
        echo "<script>alert('⚠️ La imagen supera el tamaño máximo de 5MB.'); window.history.back();</script>";
        exit;
    }

    // Preparar carpeta de destino
    $carpeta_destino = __DIR__ . DIRECTORY_SEPARATOR . "productos" . DIRECTORY_SEPARATOR;
    if (!file_exists($carpeta_destino)) {
        if (!mkdir($carpeta_destino, 0777, true)) {
            echo "<script>alert('⚠️ No se pudo crear la carpeta de destino para las imágenes.'); window.history.back();</script>";
            exit;
        }
    }

    // Generar nombre seguro para la imagen
    $ext = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
    $nombre_archivo = bin2hex(random_bytes(8)) . "." . $ext;
    $ruta_destino_fs = $carpeta_destino . $nombre_archivo; // ruta en servidor
    $ruta_destino_bd = "productos/" . $nombre_archivo; // ruta a guardar en BD (web relative)

    if (!move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta_destino_fs)) {
        echo "<script>alert('⚠️ Error al mover la imagen al servidor.'); window.history.back();</script>";
        exit;
    }

    // Guardar en base de datos según la estructura: id_usuario, id_categoria (NULL permitido), nombre, descripcion (NULL permitido), precio, stock, imagen, fecha_publicacion (NOW), vendido
    $sql = "INSERT INTO productos (id_usuario, id_categoria, nombre, descripcion, precio, stock, imagen, fecha_publicacion, vendido)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), ?)";

    if (!($stmt = $conn->prepare($sql))) {
        // eliminar archivo subido si falla la consulta
        @unlink($ruta_destino_fs);
        echo "<script>alert('❌ Error en la consulta a la base de datos.'); window.history.back();</script>";
        exit;
    }

    // Tipos: i (int) - s (string) - d (double)
    // id_usuario (i), id_categoria (i|NULL), nombre (s), descripcion (s|NULL), precio (d), stock (i), imagen (s), vendido (i)
    $vendido = 0;
    $stmt->bind_param("iissdisi", $usuario_id, $id_categoria, $nombre, $descripcion, $precio, $stock, $ruta_destino_bd, $vendido);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        echo "<script>
                alert('✅ Producto subido correctamente.');
                window.location.href = 'mis_productos.php';
              </script>";
        exit;
    } else {
        // eliminar archivo subido si falla el insert
        @unlink($ruta_destino_fs);
        $stmt->close();
        $conn->close();
        echo "<script>alert('❌ Error al guardar el producto en la base de datos.'); window.history.back();</script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ZINKRA | Subir producto</title>
  <style>
    /* === ESTILO PRINCIPAL INCLUIDO === */
    @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;900&family=Rajdhani:wght@400;600&display=swap');

    :root {
      --accent: #00d8ff;
      --accent-strong: #00eaff;
      --bg1: #021222;
      --bg2: #010512;
    }

    body {
      margin: 0;
      font-family: 'Rajdhani', sans-serif;
      background: radial-gradient(circle at 20% 20%, var(--bg1), var(--bg2) 60%, #000000 100%);
      color: #e0faff;
      overflow-x: hidden;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
    }

    header {
      background: rgba(0, 10, 25, 0.6);
      padding: 1.5em 2em;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 1px solid rgba(0, 200, 255, 0.3);
      box-shadow: 0 0 25px rgba(0, 234, 255, 0.15);
      backdrop-filter: blur(8px);
    }

    .logo img {
      width: 64px;
      height: 64px;
      border-radius: 50%;
      border: 2px solid rgba(0, 234, 255, 0.7);
      box-shadow: 0 0 20px rgba(0, 234, 255, 0.5);
    }

    header h1 {
      font-family: 'Orbitron', sans-serif;
      margin: 0;
      font-size: 1.6rem;
      letter-spacing: 3px;
      color: var(--accent);
      text-shadow: 0 0 30px rgba(0, 234, 255, 0.6);
    }

    header nav a {
      color: #cfefff;
      margin-left: 18px;
      text-decoration: none;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 1px;
      transition: all 0.3s ease;
    }

    header nav a:hover {
      color: var(--accent-strong);
      text-shadow: 0 0 12px rgba(0, 234, 255, 0.8);
    }

    header nav a.active {
      color: var(--accent-strong);
      border-bottom: 2px solid rgba(0, 234, 255, 0.5);
      padding-bottom: 4px;
    }

    /* Contenedor principal */
    .container {
      max-width: 980px;
      margin: 40px auto;
      padding: 20px;
    }

    .panel {
      background: rgba(0, 25, 45, 0.45);
      border: 1px solid rgba(0, 234, 255, 0.12);
      border-radius: 16px;
      padding: 28px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.6);
      backdrop-filter: blur(10px);
    }

    .panel h2 {
      margin-top: 0;
      color: var(--accent);
      font-family: 'Orbitron', sans-serif;
      text-shadow: 0 0 12px rgba(0, 234, 255, 0.4);
    }

    .form-grid {
      display: grid;
      grid-template-columns: 1fr 320px;
      gap: 20px;
      align-items: start;
    }

    @media (max-width: 900px) {
      .form-grid { grid-template-columns: 1fr; }
    }

    label { display: block; color: #cfefff; font-weight: 600; margin-bottom: 6px; }
    input[type="text"], input[type="number"], textarea, select {
      width: 100%;
      padding: 10px 12px;
      border-radius: 10px;
      border: 1px solid rgba(0,200,255,0.12);
      background: rgba(0,0,0,0.25);
      color: #eafcff;
      outline: none;
      box-shadow: inset 0 0 10px rgba(0,0,0,0.25);
    }

    input[type="file"] {
      color: #eafcff;
    }

    textarea { min-height: 120px; resize: vertical; }

    .preview {
      text-align: center;
      border-radius: 12px;
      padding: 12px;
      background: rgba(0, 10, 18, 0.35);
      border: 1px dashed rgba(0,234,255,0.08);
    }

    .preview img {
      max-width: 100%;
      border-radius: 8px;
      display:block;
      margin: 0 auto 10px;
      box-shadow: 0 6px 24px rgba(0,0,0,0.6);
    }

    .btn-primary {
      background: linear-gradient(90deg, rgba(0, 234, 255, 0.9), rgba(0, 90, 255, 0.9));
      color: #fff;
      padding: 12px 20px;
      border: none;
      border-radius: 12px;
      font-weight: 700;
      cursor: pointer;
      box-shadow: 0 8px 30px rgba(0,234,255,0.12);
      transition: transform .18s ease, box-shadow .18s ease;
    }
    .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 12px 50px rgba(0,234,255,0.2); }

    footer {
      background-color: rgba(0, 0, 10, 0.8);
      text-align: center;
      padding: 18px;
      font-size: 0.95rem;
      color: #9eeeff;
      margin-top: 40px;
      border-top: 1px solid rgba(0, 234, 255, 0.12);
    }

    .small-note { color: #bfe9ff; font-size: .95rem; margin-top: 8px; }
  </style>
</head>
<body>

  <header>
    <div class="logo">
      <img src="cce23eff-b6d0-477c-a695-59ee26cc2638.jpg" alt="Logo ZINKRA">
    </div>
    <h1>ZINKRA</h1>
    <nav>
      <a href="principal.php">Inicio</a>
      <?php
        if (!isset($_SESSION['logueado']) || $_SESSION['logueado'] !== true) {
            echo "<a href='registro.html'>Registrarse</a>";
            echo "<a href='login.html'>Iniciar Sesión</a>";
        } else {
            echo "<a href='dashboard.php'>Volver al panel</a>";
            echo "<a href='logout.php'>Cerrar sesión</a>";
        }
      ?>
    </nav>
  </header>

  <main class="container">
    <div class="panel">
      <h2>Subir producto</h2>
      <p class="small-note">Completa los datos del producto. La imagen máxima es 5MB (JPG, PNG, GIF, WEBP).</p>

      <form action="subir_producto.php" method="post" enctype="multipart/form-data" id="uploadForm">
        <div class="form-grid">
          <div>
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" required>

            <label for="descripcion" style="margin-top:12px;">Descripción</label>
            <textarea id="descripcion" name="descripcion" rows="6"></textarea>

            <label for="precio" style="margin-top:12px;">Precio</label>
            <input type="number" id="precio" name="precio" step="0.01" required>

            <label for="stock" style="margin-top:12px;">Stock</label>
            <input type="number" id="stock" name="stock" required>

            <label for="categoria" style="margin-top:12px;">Categoría</label>
            <select id="categoria" name="categoria">
              <option value="">Sin categoría</option>
              <?php foreach ($categorias as $c): ?>
                <option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div>
            <div class="preview" id="previewBox">
              <img id="previewImg" src="productos/placeholder.png" alt="Vista previa">
              <div class="small-note">Vista previa de la imagen</div>
            </div>

            <label for="imagen" style="margin-top:12px;">Imagen</label>
            <input type="file" id="imagen" name="imagen" accept="image/*" required>

            <div style="margin-top:16px; display:flex; gap:10px; align-items:center;">
              <button type="submit" class="btn-primary">Subir producto</button>
              <a href="mis_productos.php" class="btn-primary" style="background:transparent; border:1px solid rgba(0,234,255,0.12); padding:10px 14px; text-decoration:none; display:inline-block;">Mis productos</a>
            </div>
          </div>
        </div>
      </form>
    </div>
  </main>

  <footer>
    &copy; 2025 ZINKRA. Todos los derechos reservados.
  </footer>

  <script>
    (function(){
      // resaltar link activo
      var links = document.querySelectorAll('header nav a');
      var current = (location.pathname.split('/').pop() || '').toLowerCase();
      if (!current) current = 'principal.php';
      links.forEach(function(a){
        var href = (a.getAttribute('href') || '').split('?')[0].split('#')[0].toLowerCase();
        if (href === '' || href === '#') href = 'principal.php';
        if (href === current) {
          a.classList.add('active');
          a.setAttribute('aria-current', 'page');
        }
      });

      // preview de imagen
      var input = document.getElementById('imagen');
      var img = document.getElementById('previewImg');
      input.addEventListener('change', function(){
        var file = this.files && this.files[0];
        if (!file) return;
        if (!file.type.startsWith('image/')) return;
        var reader = new FileReader();
        reader.onload = function(e){ img.src = e.target.result; };
        reader.readAsDataURL(file);