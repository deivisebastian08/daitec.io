<?php include __DIR__ . '/partials/header.php'; ?>

<section class="hero">
  <div class="hero-inner container">
    <div class="kicker">Soluciones tecnológicas para la minería en Perú</div>
    <h1>DAITEC INGENIERÍA y<br/>CONSULTORÍA S.A.C.</h1>
    <p>Software a medida, automatización de procesos, consultoría ambiental y capacitación técnica para la pequeña y mediana minería.</p>
    <div class="cta-row">
      <a class="btn btn-ghost" href="/pages/servicios.php">Descubre más</a>
      <a class="btn btn-primary" href="/pages/contacto.php">Contáctanos</a>
    </div>
  </div>
  <div class="features-strip">
    <div class="features">
      <article class="feature">
        <h4>Desarrollo de Software</h4>
        <p>Soluciones personalizadas para la minería.</p>
      </article>
      <article class="feature">
        <h4>Consultoría Ambiental</h4>
        <p>Automatización de procesos eficientes.</p>
      </article>
      <article class="feature">
        <h4>Capacitación Técnica</h4>
        <p>Mejora continua en operaciones mineras.</p>
      </article>
    </div>
  </div>
</section>

<section class="container two-col">
  <div>
    <div class="eyebrow">Innovación en minería sostenible</div>
    <h2>Tecnología, eficiencia y sostenibilidad</h2>
    <p class="lead">En DAITEC, ofrecemos soluciones tecnológicas enfocadas en sostenibilidad y mejora continua para impulsar la eficiencia de las empresas mineras.</p>
    <div class="cta-row" style="margin-top:16px">
      <a class="btn" href="/pages/contacto.php">Contáctanos hoy</a>
    </div>
  </div>
  <div>
    <img class="rounded" src="/assets/img/innovacion.jpg" alt="Innovación minera" />
  </div>
</section>

<section id="servicios" class="alt">
  <div class="container">
    <h2 style="text-align:center">Servicios Innovadores</h2>
    <p style="text-align:center; color:#5a6a72; max-width:760px; margin:0 auto 26px">Soluciones tecnológicas para la minería sostenible y eficiente.</p>
    <div class="services">
      <div><img class="rounded" src="/assets/img/estratos.jpg" alt="Estratos geológicos"/></div>
      <div>
        <div class="service-card">
          <h3>Consultoría Especializada</h3>
          <p>Asesoramiento en medio ambiente y gestión de proyectos mineros.</p>
        </div>
        <div class="service-card" style="margin-top:14px">
          <h3>Desarrollo de Software</h3>
          <p>Optimización de procesos mineros y administrativos.</p>
        </div>
        <div class="service-card" style="margin-top:14px">
          <h3>Automatización de Controles</h3>
          <p>Implementación de sistemas automatizados para mejorar la eficiencia operativa.</p>
        </div>
      </div>
    </div>

    <div class="newsletter" style="margin-top:28px">
      <h3 style="margin:0 0 8px">Suscríbete a nuestras novedades</h3>
      <p style="margin:0 0 14px; color:#a6c8c2">Recibe información sobre nuestros servicios y soluciones</p>
      <form onsubmit="event.preventDefault(); alert('¡Gracias! Nos pondremos en contacto.');">
        <input class="input" type="text" name="company" placeholder="Nombre de la empresa" aria-label="Nombre de la empresa" />
        <button class="btn btn-green" type="submit">Enviar consulta</button>
      </form>
    </div>
  </div>
</section>

<section id="soluciones">
  <div class="container">
    <h2 style="text-align:center">Galería</h2>
    <p style="text-align:center; color:#5a6a72; max-width:760px; margin:0 auto 24px">Explora nuestras soluciones y proyectos destacados.</p>
    <div class="gallery" role="list">
      <?php global $proyectos; foreach($proyectos as $p): ?>
        <img role="listitem" src="<?= $p['img'] ?>" alt="<?= htmlspecialchars($p['title']) ?>" loading="lazy" decoding="async" sizes="(max-width: 700px) 100vw, (max-width: 1100px) 50vw, 33vw"/>
      <?php endforeach; ?>
    </div>
    <div class="center" style="margin-top:22px">
      <a class="btn" href="/pages/servicios.php">Ver más proyectos</a>
    </div>
  </div>
</section>

<section class="container">
  <h2 style="text-align:center">Nuestro Equipo</h2>
  <p style="text-align:center; color:#5a6a72; max-width:760px; margin:0 auto 24px">Conoce al personal técnico y profesional de DAITEC.</p>
  <div class="team-grid">
    <?php foreach($team as $m): ?>
      <a class="team-card" href="/perfiles/<?= $m['slug'] ?>.php">
        <img src="<?= $m['avatar'] ?>" alt="<?= htmlspecialchars($m['name']) ?>" loading="lazy" decoding="async" sizes="(max-width: 700px) 50vw, (max-width: 1100px) 33vw, 20vw"/>
        <div class="name"><?= htmlspecialchars($m['name']) ?></div>
        <div class="role"><?= htmlspecialchars($m['role']) ?></div>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
