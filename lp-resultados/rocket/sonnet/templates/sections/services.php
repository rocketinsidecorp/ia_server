<?php /** @var array $content */ ?>
<section class="section section-alt" id="servicos" aria-labelledby="services-title">
  <div class="container">
    <div class="section-head">
      <p class="eyebrow">Serviços</p>
      <h2 id="services-title">Do primeiro diagnóstico ao produto no ar.</h2>
      <p class="muted">Contrate uma frente específica ou o ciclo completo.</p>
    </div>

    <ul class="services-grid">
      <?php foreach ($content['services'] as $key => $service): ?>
        <li class="card service-card">
          <span class="card-icon"><?= icon($service['icon']) ?></span>
          <h3><?= e($service['title']) ?></h3>
          <p><?= e($service['text']) ?></p>
          <ul class="check-list">
            <?php foreach ($service['items'] as $item): ?>
              <li><?= e($item) ?></li>
            <?php endforeach; ?>
          </ul>
          <a class="card-link" href="/?servico=<?= e($key) ?>#contato" data-service="<?= e($key) ?>">
            Solicitar proposta<span class="sr-only"> de <?= e($service['title']) ?></span> <?= icon('arrow') ?>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
