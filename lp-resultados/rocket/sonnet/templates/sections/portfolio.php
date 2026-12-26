<?php
/** @var array $content */

// Abstract interface sketches: no real data, no performance figures.
$art = [
    'tax' => '<rect x="24" y="26" width="120" height="148" rx="10" class="art-panel"/>'
        . '<path class="art-line" d="M42 52h70M42 70h84M42 88h56"/>'
        . '<path class="art-accent" d="m42 120 8 8 14-16M42 148l8 8 14-16"/>'
        . '<path class="art-line" d="M76 122h50M76 150h38"/>'
        . '<rect x="160" y="26" width="136" height="148" rx="10" class="art-panel"/>'
        . '<path class="art-grid" d="M160 62h136M194 62v112M228 62v112M262 62v112M160 99h136M160 136h136"/>'
        . '<rect x="199" y="104" width="24" height="27" rx="5" class="art-fill"/>'
        . '<rect x="233" y="67" width="24" height="27" rx="5" class="art-fill art-soft"/>',
    'health' => '<rect x="24" y="26" width="148" height="148" rx="10" class="art-panel"/>'
        . '<rect x="42" y="44" width="34" height="34" rx="6" class="art-fill art-faint"/><rect x="81" y="44" width="34" height="34" rx="6" class="art-fill art-soft"/><rect x="120" y="44" width="34" height="34" rx="6" class="art-fill"/>'
        . '<rect x="42" y="83" width="34" height="34" rx="6" class="art-fill art-faint"/><rect x="81" y="83" width="34" height="34" rx="6" class="art-fill art-faint"/><rect x="120" y="83" width="34" height="34" rx="6" class="art-fill art-soft"/>'
        . '<rect x="42" y="122" width="34" height="34" rx="6" class="art-fill art-faint"/><rect x="81" y="122" width="34" height="34" rx="6" class="art-fill art-faint"/><rect x="120" y="122" width="34" height="34" rx="6" class="art-fill art-faint"/>'
        . '<rect x="188" y="26" width="108" height="148" rx="10" class="art-panel"/>'
        . '<path class="art-accent" d="M202 72h18l9-22 14 44 10-28 6 6h23"/>'
        . '<path class="art-line" d="M204 118h76M204 136h58M204 154h68"/>',
    'crm' => '<rect x="24" y="26" width="84" height="148" rx="10" class="art-panel"/><rect x="118" y="26" width="84" height="148" rx="10" class="art-panel"/><rect x="212" y="26" width="84" height="148" rx="10" class="art-panel"/>'
        . '<path class="art-line" d="M36 46h40M130 46h52M224 46h34"/>'
        . '<rect x="34" y="60" width="64" height="30" rx="6" class="art-fill art-soft"/><rect x="34" y="96" width="64" height="30" rx="6" class="art-fill art-faint"/><rect x="34" y="132" width="64" height="30" rx="6" class="art-fill art-faint"/>'
        . '<rect x="128" y="60" width="64" height="30" rx="6" class="art-fill"/><rect x="128" y="96" width="64" height="30" rx="6" class="art-fill art-faint"/>'
        . '<rect x="222" y="60" width="64" height="30" rx="6" class="art-fill art-soft"/>'
        . '<path class="art-accent" d="M98 75h30M192 75h30"/>',
];
?>
<section class="section" id="portfolio" aria-labelledby="portfolio-title">
  <div class="container">
    <div class="section-head">
      <p class="eyebrow">Portfólio</p>
      <h2 id="portfolio-title">Conceitos que mostram como pensamos.</h2>
      <p class="muted">Projetos conceituais, com telas ilustrativas. Não representam casos de clientes nem resultados comerciais.</p>
    </div>

    <ul class="portfolio-grid">
      <?php foreach ($content['portfolio'] as $project): ?>
        <li class="card project">
          <div class="project-art project-art-<?= e($project['art']) ?>">
            <svg viewBox="0 0 320 200" aria-hidden="true" focusable="false"><?= $art[$project['art']] ?></svg>
            <span class="badge">Projeto conceito</span>
          </div>
          <div class="project-body">
            <p class="project-field"><?= e($project['field']) ?></p>
            <h3><?= e($project['name']) ?></h3>
            <p><?= e($project['text']) ?></p>
            <ul class="tags">
              <?php foreach ($project['tags'] as $tag): ?>
                <li><?= e($tag) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
