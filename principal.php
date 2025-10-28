<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ZINKRA | Vende y Compra Fácil</title>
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
    }

    /* === HEADER === */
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
      width: 80px;
      height: 80px;
      border-radius: 50%;
      border: 2px solid rgba(0, 234, 255, 0.7);
      box-shadow: 0 0 20px rgba(0, 234, 255, 0.5);
      filter: drop-shadow(0 0 12px rgba(0, 234, 255, 0.4));
    }

    header h1 {
      font-family: 'Orbitron', sans-serif;
      margin: 0;
      font-size: 2.3rem;
      letter-spacing: 3px;
      color: #00d8ff;
      text-shadow: 0 0 30px rgba(0, 234, 255, 0.6);
      filter: brightness(1.4);
    }

    header nav a {
      color: #cfefff;
      margin-left: 25px;
      text-decoration: none;
      font-weight: 600;
      position: relative;
      text-transform: uppercase;
      letter-spacing: 1px;
      transition: all 0.3s ease;
    }

    header nav a:hover {
      color: #00eaff;
      text-shadow: 0 0 12px rgba(0, 234, 255, 0.8);
    }

    header nav a.active {
      color: #00eaff;
      border-bottom: 2px solid rgba(0, 234, 255, 0.5);
      padding-bottom: 4px;
    }

    /* === INTRO === */
    .intro {
      text-align: center;
      padding: 100px 20px 60px;
      background: radial-gradient(circle at center, rgba(0, 234, 255, 0.07), transparent 70%);
      animation: pulseGlow 4s infinite alternate ease-in-out;
    }

    @keyframes pulseGlow {
      from { text-shadow: 0 0 10px rgba(0, 234, 255, 0.4); }
      to { text-shadow: 0 0 25px rgba(0, 234, 255, 0.8); }
    }

    .intro h2 {
      font-size: 3rem;
      margin-bottom: 20px;
      color: #00d8ff;
      font-family: 'Orbitron', sans-serif;
      text-shadow: 0 0 25px rgba(0, 234, 255, 0.7);
      filter: brightness(1.3);
    }

    .intro p {
      font-size: 1.2rem;
      max-width: 700px;
      margin: 0 auto;
      color: #b9dff3;
      line-height: 1.7;
    }

    /* === BOTÓN TIENDA === */
    .seccion-tienda {
      text-align: center;
      margin-top: 40px;
    }

    .boton-tienda {
      background: linear-gradient(90deg, rgba(0, 234, 255, 0.8), rgba(0, 90, 255, 0.8));
      color: #ffffff;
      padding: 16px 35px;
      font-size: 22px;
      font-weight: bold;
      border: none;
      border-radius: 16px;
      cursor: pointer;
      text-transform: uppercase;
      letter-spacing: 2px;
      box-shadow: 0 0 25px rgba(0, 234, 255, 0.4);
      transition: all 0.4s ease;
      backdrop-filter: blur(5px);
    }

    .boton-tienda:hover {
      background: linear-gradient(90deg, rgba(0, 90, 255, 0.9), rgba(0, 234, 255, 0.9));
      transform: scale(1.08);
      box-shadow: 0 0 40px rgba(0, 234, 255, 0.7);
      filter: brightness(1.3);
    }

    /* === CUADROS === */
    .cuadros {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 35px;
      padding: 60px 20px;
    }

    .cuadro {
      background: rgba(0, 25, 45, 0.5);
      border: 1px solid rgba(0, 234, 255, 0.2);
      border-radius: 20px;
      padding: 35px;
      width: 310px;
      text-align: center;
      transition: all 0.3s ease;
      box-shadow: 0 0 15px rgba(0, 234, 255, 0.08);
      backdrop-filter: blur(10px);
    }

    .cuadro:hover {
      transform: translateY(-5px) scale(1.03);
      box-shadow: 0 0 35px rgba(0, 234, 255, 0.3);
      border-color: rgba(0, 234, 255, 0.6);
    }

    .cuadro h3 {
      margin-bottom: 15px;
      color: #00eaff;
      font-family: 'Orbitron', sans-serif;
      letter-spacing: 1px;
      text-shadow: 0 0 12px rgba(0, 234, 255, 0.5);
    }

    .cuadro p {
      color: #bfe9ff;
      font-size: 1rem;
      line-height: 1.6;
    }

    /* === FOOTER === */
    footer {
      background-color: rgba(0, 0, 10, 0.8);
      text-align: center;
      padding: 25px;
      font-size: 0.95rem;
      color: #9eeeff;
      letter-spacing: 1px;
      border-top: 1px solid rgba(0, 234, 255, 0.3);
      box-shadow: 0 0 20px rgba(0, 234, 255, 0.2);
      backdrop-filter: blur(5px);
    }

    /* === RESPONSIVE === */
    @media (max-width: 768px) {
      .cuadros {
        flex-direction: column;
        align-items: center;
      }

      header {
        flex-direction: column;
        text-align: center;
      }

      header nav {
        margin-top: 10px;
      }
    }
  </style>
</head>
<body>

  <header>
    <div class="logo">
      <img src="cce23eff-b6d0-477c-a695-59ee26cc2638.jpg" alt="Logo ZINKRA">
    </div>
    <h1>ZINKRA</h1>
    <nav>
      <a href="#">Inicio</a>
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

  <section class="intro">
    <h2>Bienvenido a ZINKRA</h2>
    <p>Una plataforma libre donde cualquier persona puede subir, mostrar y vender sus productos de forma sencilla y rápida.</p>
  </section>

  <section class="seccion-tienda">
    <a href="ver_productos.php">
      <button class="boton-tienda">Tienda 🛍️</button>
    </a>
  </section>

  <section class="cuadros">
    <div class="cuadro">
      <h3>📦 Sube tus productos</h3>
      <p>Regístrate y empieza a publicar lo que quieras vender, sin restricciones ni complicaciones.</p>
    </div>
    <div class="cuadro">
      <h3>🛒 Compra directamente</h3>
      <p>Explora miles de productos nuevos y usados, contacta con el vendedor y haz tu compra al instante.</p>
    </div>
    <div class="cuadro">
      <h3>🌐 Comunidad libre</h3>
      <p>ZINKRA es para todos. Una comunidad abierta, moderna y sin comisiones por ventas.</p>
    </div>
  </section>

  <footer>
    &copy; 2025 ZINKRA. Todos los derechos reservados.
  </footer>

  <script>
    (function(){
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
    })();
  </script>

</body>
</html>
