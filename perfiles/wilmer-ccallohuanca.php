<?php $name = "Wilmer Ccallohuanca"; $role="Ingeniero de Proyectos"; $avatar="/assets/img/team/wilmer.jpg"; ?>
<?php include __DIR__ . '/../partials/header.php'; ?>
<section class="container two-col">
  <div>
    <h1><?= htmlspecialchars($name) ?></h1>
    <p><strong><?= htmlspecialchars($role) ?></strong></p>

    <h3>Resumen</h3>
    <p>CV: es un resumen de los datos personales, la formación académica, la experiencia laboral y las habilidades profesionales de una persona.</p>

    <h3>Formación Académica</h3>
    <ul>
      <li>[Grado/Título] — [Institución] — [Año]</li>
    </ul>

    <h3>Experiencia Laboral</h3>
    <ul>
      <li>DAITEC S.A.C. — [Cargo] — [Periodo]. Principales logros y responsabilidades.</li>
    </ul>

    <h3>Habilidades</h3>
    <ul>
      <li>Flutter, Supabase, SQL, Python, ROS/ROS2, IoT (RFID, NFC, LoRa, ESP32), sensores, telemetría.</li>
    </ul>
  </div>
  <div>
    <img class="rounded" src="<?= htmlspecialchars($avatar) ?>" alt="<?= htmlspecialchars($name) ?>"/>
  </div>
</section>
<?php include __DIR__ . '/../partials/footer.php'; ?>