<?php /** @var array $content */ ?>
<section class="section section-alt" id="faq" aria-labelledby="faq-title">
  <div class="container narrow">
    <div class="section-head">
      <p class="eyebrow">Perguntas frequentes</p>
      <h2 id="faq-title">Antes de começar.</h2>
    </div>

    <div class="accordion">
      <?php foreach ($content['faq'] as [$question, $answer]): ?>
        <details name="faq">
          <summary><span><?= e($question) ?></span></summary>
          <div class="answer"><p><?= e($answer) ?></p></div>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
