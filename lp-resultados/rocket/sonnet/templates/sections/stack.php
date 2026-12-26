<?php /** @var array $content */ ?>
<section class="section" id="tecnologias" aria-labelledby="stack-title">
  <div class="container">
    <div class="section-head">
      <p class="eyebrow">Tecnologias</p>
      <h2 id="stack-title">Ferramentas escolhidas pelo problema, não pela moda.</h2>
    </div>

    <div class="filters" role="group" aria-label="Filtrar tecnologias">
      <button type="button" class="filter" data-filter="todas" aria-pressed="true">Todas</button>
      <?php foreach ($content['stack_groups'] as $key => $label): ?>
        <button type="button" class="filter" data-filter="<?= e($key) ?>" aria-pressed="false"><?= e($label) ?></button>
      <?php endforeach; ?>
    </div>

    <ul class="stack-grid">
      <?php foreach ($content['stack'] as [$glyph, $name, $group, $description]): ?>
        <li class="tech" data-group="<?= e($group) ?>">
          <span class="tech-glyph" aria-hidden="true"><?= e($glyph) ?></span>
          <span>
            <strong><?= e($name) ?></strong>
            <small><?= e($description) ?></small>
          </span>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
