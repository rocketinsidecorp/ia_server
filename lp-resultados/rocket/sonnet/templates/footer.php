<?php
/** @var array $content @var bool $isHome */
$base = $isHome ? '' : '/';
?>
</main>
<footer class="site-footer">
  <div class="container footer-grid">
    <div class="footer-brand">
      <a class="brand" href="/" aria-label="Rocket Inside, página inicial">
        <?= logo_mark('footer') ?>
        <span class="brand-name">Rocket <strong>Inside</strong></span>
      </a>
      <p>Engenharia de software, Inteligência Artificial e automação para empresas em transformação.</p>
    </div>

    <nav aria-label="Rodapé">
      <h2>Navegação</h2>
      <ul>
        <?php foreach ($content['nav'] as $anchor => $label): ?>
          <li><a href="<?= e($base . '#' . $anchor) ?>"><?= e($label) ?></a></li>
        <?php endforeach; ?>
        <li><a href="<?= e($base) ?>#contato">Contato</a></li>
      </ul>
    </nav>

    <div>
      <h2>Serviços</h2>
      <ul class="footer-services">
        <?php foreach ($content['services'] as $key => $service): ?>
          <li><a href="/?servico=<?= e($key) ?>#contato" data-service="<?= e($key) ?>"><?= e($service['title']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>

  <div class="container footer-bottom">
    <p>&copy; <?= e(date('Y')) ?> Rocket Inside. Todos os direitos reservados.</p>
    <p><a href="/privacy.php">Política de Privacidade</a></p>
  </div>
</footer>
</body>
</html>
