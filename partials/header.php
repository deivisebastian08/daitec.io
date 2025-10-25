<?php include __DIR__ . '/../config.php'; ?>
<!DOCTYPE html>
<html lang="es-PE">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= htmlspecialchars($site['name']) ?></title>
  <meta name="description" content="Soluciones tecnológicas para la pequeña y mediana minería en Perú: software, automatización, consultoría y capacitación."/>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/style.css"/>
</head>
<body>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="/index.php" aria-label="Volver al inicio">
      <div class="brand-logo">DA</div>
      <span class="brand-title">DAITEC</span>
    </a>
    <?php include __DIR__ . '/navbar.php'; ?>
    <button id="burger" class="burger" aria-label="Abrir menú">☰</button>
  </div>
  <div id="mobilePanel" class="mobile-panel" role="dialog" aria-modal="true" aria-label="Menú móvil">
    <a href="/index.php">Inicio</a>
    <a href="/pages/servicios.php">Servicios</a>
    <a href="/pages/soluciones.php">Soluciones</a>
    <a href="/pages/contacto.php">Contacto</a>
    <a href="/pages/personal.php">Equipo</a>
  </div>
</header>
<main>
