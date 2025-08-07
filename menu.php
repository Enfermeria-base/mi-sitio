<?php
session_start();
if (!isset($_SESSION['nombre'])) {
    header("Location: login.html");
    exit();
}
$nombre = $_SESSION['nombre'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Mis Citas Médicas</title>
  <style>
    * {
      margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif;
    }
    body {
      background-color: #f2f7ff;
      color: #333;
    }
    header {
      background-color: #0077b6;
      padding: 10px 40px 20px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    .header-top {
      display: flex;
      justify-content: space-between; /* título izquierda, acciones derecha */
      align-items: center;
      flex-wrap: wrap;
    }
    header h1 {
      color: #fff;
      font-size: 26px;
      margin: 0;
      min-width: 200px;
    }
    .user-actions {
      display: flex;
      gap: 10px;
      align-items: center;
    }
    .user-name-btn {
      background-color: #2ecc71;
      color: white;
      font-weight: bold;
      font-size: 16px;
      border: none;
      padding: 8px 14px;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    .user-name-btn:hover {
      background-color: #27ae60;
    }
    .logout-btn {
      background-color: #d62828;
      color: white;
      padding: 8px 14px;
      text-decoration: none;
      border-radius: 6px;
      font-weight: bold;
      transition: background 0.3s ease;
    }
    .logout-btn:hover {
      background-color: #a4161a;
    }
    nav.menu {
      display: flex;
      gap: 15px;
      margin-top: 10px;
      flex-wrap: wrap;
      justify-content: center; /* CENTRAR menú */
    }
    nav.menu a {
      padding: 12px 20px;
      background-color: #00b4d8;
      color: white;
      text-decoration: none;
      border-radius: 8px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.2);
      transition: 0.3s ease;
      font-weight: bold;
    }
    nav.menu a:hover {
      background-color: #48cae4;
      transform: translateY(-2px);
    }
    /* Resto del contenido igual */
    .hero {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      align-items: center;
      padding: 50px 20px;
      background-color: #caf0f8;
    }
    .hero-text {
      flex: 1 1 300px;
      max-width: 500px;
      margin-right: 40px;
    }
    .hero-text h2 {
      font-size: 32px;
      color: #023e8a;
      margin-bottom: 15px;
    }
    .hero-text p {
      font-size: 18px;
      margin-bottom: 20px;
    }
    .hero img {
      max-width: 350px;
      width: 100%;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    .about {
      padding: 50px 20px;
      background-color: white;
      text-align: center;
    }
    .about h3 {
      font-size: 28px;
      color: #0077b6;
      margin-bottom: 20px;
    }
    .about p {
      font-size: 17px;
      line-height: 1.7;
      max-width: 800px;
      margin: auto;
      margin-bottom: 15px;
    }
    @media screen and (max-width: 768px) {
      header {
        padding: 10px 20px 15px;
      }
      .header-top {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
      }
      .user-actions {
        justify-content: flex-start;
        width: 100%;
        gap: 10px;
      }
      nav.menu {
        flex-direction: column;
        gap: 10px;
        justify-content: center;
      }
      .hero {
        flex-direction: column;
        text-align: center;
      }
      .hero-text {
        margin: 0 0 30px 0;
      }
    }
  </style>
</head>
<body>
  <header>
    <div class="header-top">
      <h1>Mis Citas Médicas</h1>
      <div class="user-actions">
        <button class="user-name-btn" id="btnNombre"><?php echo htmlspecialchars($nombre); ?></button>
        <a href="cerrar.php" class="logout-btn">Cerrar sesión</a>
      </div>
    </div>

    <nav class="menu">
      <a href="informacion.html">Información sobre mi salud</a>
      <a href="calendario.html">Calendario</a>
      <a href="historial clinico.html">Historial clínico</a>
    </nav>
  </header>

  <section class="hero">
    <div class="hero-text">
      <h2>¡Bienvenido, <?php echo htmlspecialchars($nombre); ?>!</h2>
      <p>Tu bienestar es nuestra prioridad. Accede fácilmente a tus citas, historial y más desde una plataforma segura y amigable.</p>
    </div>
    <img src="trabajo hospitales.jpg" alt="Salud y tecnología" />
  </section>

  <section class="about">
    <h3>La medicina es un arte</h3>
    <p>"La medicina es más que una ciencia; es un compromiso profundo con la vida, la dignidad y el bienestar del ser humano. Cada diagnóstico, cada tratamiento y cada gesto de cuidado reflejan la vocación de quienes han elegido servir a los demás con ética, conocimiento y sensibilidad."</p>
    <p>Esperamos que realmente disfrutes de nuestra página 😊</p>
  </section>

  <script>
    document.getElementById('btnNombre').addEventListener('click', function() {
      alert('Hola <?php echo addslashes($nombre); ?>, Como estamos hoy?😎');
    });
  </script>
</body>
</html>
