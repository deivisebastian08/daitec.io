<?php include __DIR__ . '/../partials/header.php'; ?>
<section class="page-hero container"><h1>Equipo DAITEC</h1><p class="lead">Perfiles profesionales y CV del equipo.</p></section>
<section class="container">
  <div class="team-grid">
    <?php foreach($team as $m): ?>
      <a class="team-card" href="/perfiles/<?= $m['slug'] ?>.php">
        <img src="<?= $m['avatar'] ?>" alt="<?= htmlspecialchars($m['name']) ?>"/>
        <div class="name"><?= htmlspecialchars($m['name']) ?></div>
        <div class="role"><?= htmlspecialchars($m['role']) ?></div>
      </a>
    <?php endforeach; ?>
  </div>
</section>
<?php include __DIR__ . '/../partials/footer.php'; ?>