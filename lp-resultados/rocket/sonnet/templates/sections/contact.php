<?php
/** @var array $content @var string $csrfToken @var ?array $flash @var string $selectedService */
$errors = $flash['errors'] ?? [];
$old = $flash['old'] ?? [];
$value = static fn (string $field): string => (string) ($old[$field] ?? '');
$selected = $value('service') !== '' ? $value('service') : $selectedService;
$invalid = static fn (string $field): string => isset($errors[$field]) ? ' aria-invalid="true"' : '';
$error = static fn (string $field): string => '<p class="field-error" id="erro-' . $field . '">' . e($errors[$field] ?? '') . '</p>';
$options = array_map(static fn (array $s): string => $s['title'], $content['services']) + ['outro' => 'Outro assunto'];
?>
<section class="section contact" id="contato" aria-labelledby="contact-title">
  <div class="container contact-grid">
    <div class="contact-intro">
      <p class="eyebrow">Contato</p>
      <h2 id="contact-title">Vamos colocar sua ideia em <span class="gradient-text">órbita?</span></h2>
      <p class="lead">Conte o que você precisa resolver. Não é preciso ter a especificação pronta.</p>
      <ol class="next-steps">
        <li><strong>Lemos sua mensagem</strong><span>e entendemos o contexto.</span></li>
        <li><strong>Conversamos</strong><span>para esclarecer objetivos e restrições.</span></li>
        <li><strong>Propomos um caminho</strong><span>com escopo e próximos passos.</span></li>
      </ol>
    </div>

    <form class="card contact-form" id="form-contato" method="post" action="/contact.php" accept-charset="UTF-8">
      <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

      <div class="hp" aria-hidden="true">
        <label for="ri_hp">Não preencha este campo</label>
        <input type="text" id="ri_hp" name="ri_hp" tabindex="-1" autocomplete="off">
      </div>

      <div class="field">
        <label for="name">Nome completo</label>
        <input type="text" id="name" name="name" autocomplete="name" required minlength="3" maxlength="100" aria-describedby="erro-name" value="<?= e($value('name')) ?>"<?= $invalid('name') ?>>
        <?= $error('name') ?>
      </div>

      <div class="field-row">
        <div class="field">
          <label for="email">E-mail</label>
          <input type="email" id="email" name="email" autocomplete="email" inputmode="email" required maxlength="254" aria-describedby="erro-email" value="<?= e($value('email')) ?>"<?= $invalid('email') ?>>
          <?= $error('email') ?>
        </div>
        <div class="field">
          <label for="phone">Telefone <span class="optional">(opcional)</span></label>
          <input type="tel" id="phone" name="phone" autocomplete="tel" maxlength="25" aria-describedby="erro-phone" value="<?= e($value('phone')) ?>"<?= $invalid('phone') ?>>
          <?= $error('phone') ?>
        </div>
      </div>

      <div class="field-row">
        <div class="field">
          <label for="company">Empresa <span class="optional">(opcional)</span></label>
          <input type="text" id="company" name="company" autocomplete="organization" maxlength="120" aria-describedby="erro-company" value="<?= e($value('company')) ?>"<?= $invalid('company') ?>>
          <?= $error('company') ?>
        </div>
        <div class="field">
          <label for="service">Serviço de interesse</label>
          <select id="service" name="service" required aria-describedby="erro-service"<?= $invalid('service') ?>>
            <option value="">Selecione</option>
            <?php foreach ($options as $key => $label): ?>
              <option value="<?= e($key) ?>"<?= $selected === $key ? ' selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
          <?= $error('service') ?>
        </div>
      </div>

      <div class="field">
        <label for="message">Mensagem</label>
        <textarea id="message" name="message" rows="5" required minlength="10" maxlength="2000" aria-describedby="erro-message"<?= $invalid('message') ?>><?= e($value('message')) ?></textarea>
        <?= $error('message') ?>
      </div>

      <div class="field field-check">
        <input type="checkbox" id="consent" name="consent" value="1" required aria-describedby="erro-consent"<?= $value('consent') === '1' ? ' checked' : '' ?><?= $invalid('consent') ?>>
        <label for="consent">Li e aceito a <a href="/privacy.php" target="_blank" rel="noopener">Política de Privacidade</a> e autorizo o contato.</label>
        <?= $error('consent') ?>
      </div>

      <button class="btn btn-primary btn-block" type="submit">Enviar mensagem</button>

      <div class="form-status<?= $flash === null ? '' : ($flash['ok'] ? ' is-success' : ' is-error') ?>" role="status" aria-live="polite"><?= e($flash['message'] ?? '') ?></div>
    </form>
  </div>
</section>
