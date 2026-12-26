<?php /** @var array $content */ ?>
<section class="section section-alt" id="processo" aria-labelledby="process-title">
  <div class="container process-grid">
    <div class="process-intro">
      <p class="eyebrow">Processo</p>
      <h2 id="process-title">Sete etapas, sem caixa-preta.</h2>
      <p class="muted">Cada fase termina com algo que você pode ver, discutir e aprovar.</p>
      <a class="btn btn-ghost" href="#contato">Começar pela descoberta</a>
    </div>

    <ol class="timeline">
      <?php foreach ($content['process'] as $index => [$title, $description, $delivery]): ?>
        <li class="step">
          <span class="step-number" aria-hidden="true"><?= $index + 1 ?></span>
          <div class="step-body">
            <h3><?= e($title) ?></h3>
            <p><?= e($description) ?></p>
            <p class="step-delivery"><span>Entrega:</span> <?= e($delivery) ?></p>
          </div>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>
