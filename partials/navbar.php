<?php
  $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
  $is = function(string $path) use ($uri){ return rtrim($uri,'/') === rtrim($path,'/'); };
?>
<nav class="navbar" aria-label="Principal">
  <a href="/index.php" class="nav-link <?= $is('/index.php') || $is('/') ? 'active' : '' ?>" <?= ($is('/index.php') || $is('/')) ? 'aria-current="page"' : '' ?>>Inicio</a>
  <a href="/pages/servicios.php" class="nav-link <?= $is('/pages/servicios.php') ? 'active' : '' ?>" <?= $is('/pages/servicios.php') ? 'aria-current="page"' : '' ?>>Servicios</a>
  <a href="/pages/soluciones.php" class="nav-link <?= $is('/pages/soluciones.php') ? 'active' : '' ?>" <?= $is('/pages/soluciones.php') ? 'aria-current="page"' : '' ?>>Soluciones</a>
  <a href="/pages/contacto.php" class="nav-link <?= $is('/pages/contacto.php') ? 'active' : '' ?>" <?= $is('/pages/contacto.php') ? 'aria-current="page"' : '' ?>>Contacto</a>
  <a href="/pages/personal.php" class="nav-link <?= $is('/pages/personal.php') ? 'active' : '' ?>" <?= $is('/pages/personal.php') ? 'aria-current="page"' : '' ?>>Equipo</a>
  <span class="flag" title="Perú">🇵🇪</span>
</nav>