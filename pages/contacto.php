<?php include __DIR__ . '/../partials/header.php'; ?>
<section class="page-hero container"><h1>Contacto</h1><p class="lead">Escríbenos y recibe respuesta en 24–48 horas.</p></section>
<section class="container">
  <form class="service-card" onsubmit="event.preventDefault(); alert('Gracias, pronto nos contactaremos.');">
    <label>Nombre<br><input class="input" type="text" required placeholder="Tu nombre"></label><br><br>
    <label>Empresa<br><input class="input" type="text" placeholder="Nombre de tu empresa"></label><br><br>
    <label>Email<br><input class="input" type="email" required placeholder="tu@correo.com"></label><br><br>
    <label>Mensaje<br><textarea class="input" rows="5" placeholder="Cuéntanos tu necesidad"></textarea></label><br><br>
    <button class="btn btn-primary" type="submit">Enviar</button>
  </form>
</section>
<?php include __DIR__ . '/../partials/footer.php'; ?>