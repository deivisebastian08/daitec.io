</main>
<footer>
  <div class="container footer-grid">
    <div>
      <h4>Contacto</h4>
      <p><strong>Teléfono:</strong> <?= htmlspecialchars($site['phone']) ?><br>
         <strong>Correo:</strong> <a href="mailto:<?= htmlspecialchars($site['email']) ?>"><?= htmlspecialchars($site['email']) ?></a><br>
         <?= htmlspecialchars($site['address']) ?></p>
    </div>
    <div>
      <h4>Redes sociales</h4>
      <div class="socials">
        <a href="#" aria-label="Instagram">ⓘ</a>
        <a href="#" aria-label="TikTok">♫</a>
        <a href="#" aria-label="WhatsApp">✆</a>
        <a href="#" aria-label="X/Twitter">𝕏</a>
      </div>
      <p class="site-url"><a href="<?= htmlspecialchars($site['url']) ?>"><?= htmlspecialchars($site['url']) ?></a></p>
    </div>
    <div>
      <h4>Ubicación</h4>
      <ul>
        <li><strong>Ciudad:</strong> <?= htmlspecialchars($site['city']) ?></li>
        <li><strong>País:</strong> <?= htmlspecialchars($site['country']) ?></li>
      </ul>
    </div>
  </div>
  <div class="container copyright">© <?= date('Y') ?> <?= htmlspecialchars($site['name']) ?> — Todos los derechos reservados.</div>
</footer>
<script src="/assets/js/script.js"></script>
</body>
</html>